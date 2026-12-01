<?php

namespace Tests\Feature;

use App\Services\FileUploadService;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SupabaseStorageTest extends TestCase
{
    public function test_uploads_and_deletes_files_through_supabase_storage(): void
    {
        Http::fake(['*' => Http::response([], 200)]);

        config([
            'filesystems.public_driver' => 'supabase',
            'services.supabase.url' => 'https://project.supabase.co',
            'services.supabase.service_role_key' => 'test-service-role-key',
            'services.supabase.storage_bucket' => 'portfolio-media',
        ]);

        $path = FileUploadService::replace(
            UploadedFile::fake()->image('portrait.jpg'),
            null,
            'profile',
        );

        $this->assertNotNull($path);
        $this->assertStringStartsWith('profile/', $path);
        $this->assertSame(
            "https://project.supabase.co/storage/v1/object/public/portfolio-media/{$path}",
            FileUploadService::url($path),
        );

        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/storage/v1/object/portfolio-media/'.$path)
            && $request->hasHeader('Authorization', 'Bearer test-service-role-key')
            && $request->hasHeader('apikey', 'test-service-role-key'));

        FileUploadService::delete('profile/old-photo.jpg');

        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE'
            && $request->url() === 'https://project.supabase.co/storage/v1/object/portfolio-media'
            && json_decode($request->body(), true) === ['prefixes' => ['profile/old-photo.jpg']]);
    }
}
