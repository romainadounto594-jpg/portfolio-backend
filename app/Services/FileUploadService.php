<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FileUploadService
{
    public static function replace(?UploadedFile $file, ?string $currentPath, string $directory, bool $remove = false): ?string
    {
        if (self::usesSupabase()) {
            if ($file) {
                $newPath = self::uploadToSupabase($file, $directory);

                if ($currentPath) {
                    self::deleteFromSupabase($currentPath);
                }

                return $newPath;
            }

            if ($remove && $currentPath) {
                self::deleteFromSupabase($currentPath);

                return null;
            }

            return $currentPath;
        }

        if ($file) {
            if ($currentPath && Storage::disk('public')->exists($currentPath)) {
                Storage::disk('public')->delete($currentPath);
            }
            return $file->store($directory, 'public');
        }

        if ($remove && $currentPath) {
            if (Storage::disk('public')->exists($currentPath)) {
                Storage::disk('public')->delete($currentPath);
            }
            return null;
        }

        return $currentPath;
    }

    public static function delete(?string $path): void
    {
        if (self::usesSupabase()) {
            if ($path) {
                self::deleteFromSupabase($path);
            }

            return;
        }

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (!self::usesSupabase()) {
            return asset('storage/'.$path);
        }

        $config = self::supabaseConfig();

        return $config['url'].'/storage/v1/object/public/'.rawurlencode($config['bucket']).'/'.self::encodePath($path);
    }

    private static function uploadToSupabase(UploadedFile $file, string $directory): string
    {
        $config = self::supabaseConfig();
        $extension = $file->guessExtension() ?: 'bin';
        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Unable to read the uploaded file.');
        }

        Http::withHeaders([
            'Authorization' => 'Bearer '.$config['key'],
            'apikey' => $config['key'],
            'cache-control' => '3600',
            'x-upsert' => 'false',
        ])
            ->timeout(60)
            ->withBody($contents, $file->getMimeType() ?: 'application/octet-stream')
            ->post($config['url'].'/storage/v1/object/'.rawurlencode($config['bucket']).'/'.self::encodePath($path))
            ->throw();

        return $path;
    }

    private static function deleteFromSupabase(string $path): void
    {
        $config = self::supabaseConfig();

        Http::withHeaders([
            'Authorization' => 'Bearer '.$config['key'],
            'apikey' => $config['key'],
        ])
            ->timeout(60)
            ->delete($config['url'].'/storage/v1/object/'.rawurlencode($config['bucket']), [
                'prefixes' => [$path],
            ])
            ->throw();
    }

    private static function usesSupabase(): bool
    {
        return config('filesystems.public_driver') === 'supabase';
    }

    private static function supabaseConfig(): array
    {
        $url = config('services.supabase.url');
        $key = config('services.supabase.service_role_key');
        $bucket = config('services.supabase.storage_bucket');

        if (!$url || !$key || !$bucket) {
            throw new RuntimeException('Supabase Storage is not fully configured.');
        }

        return [
            'url' => rtrim($url, '/'),
            'key' => $key,
            'bucket' => $bucket,
        ];
    }

    private static function encodePath(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    }
}
