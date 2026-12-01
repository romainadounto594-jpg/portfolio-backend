<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteSettingRequest;
use App\Http\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;

class AdminSiteSettingController extends Controller
{
    public function show(): JsonResponse
    {
        $settings = SiteSetting::firstOrCreate(['id' => 1], ['portfolio_name' => 'MERCER CUTS']);

        return response()->json([
            'data' => new SiteSettingResource($settings),
        ]);
    }

    public function update(SiteSettingRequest $request): JsonResponse
    {
        $settings = SiteSetting::firstOrCreate(['id' => 1], ['portfolio_name' => 'MERCER CUTS']);
        $data = $request->validated();

        $logoPath = FileUploadService::replace(
            $request->file('logo'),
            $settings->logo,
            'site',
            (bool) ($data['remove_logo'] ?? false)
        );

        $faviconPath = FileUploadService::replace(
            $request->file('favicon'),
            $settings->favicon,
            'site',
            (bool) ($data['remove_favicon'] ?? false)
        );

        $settings->update([
            'portfolio_name' => $data['portfolio_name'],
            'logo' => $logoPath,
            'favicon' => $faviconPath,
            'email' => $data['email'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'social_links' => $data['social_links'] ?? $settings->social_links,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        return response()->json([
            'message' => 'Paramètres du site enregistrés avec succès.',
            'data' => new SiteSettingResource($settings),
        ]);
    }
}
