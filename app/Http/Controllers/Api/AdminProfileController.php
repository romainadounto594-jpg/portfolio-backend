<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileSettingRequest;
use App\Http\Resources\ProfileSettingResource;
use App\Models\ProfileSetting;
use App\Services\FileUploadService;
use App\Services\YouTubeService;
use Illuminate\Http\JsonResponse;

class AdminProfileController extends Controller
{
    public function show(): JsonResponse
    {
        $profile = ProfileSetting::firstOrCreate(['id' => 1], ['editor_name' => 'Alex Mercer']);

        return response()->json([
            'data' => new ProfileSettingResource($profile),
        ]);
    }

    public function update(ProfileSettingRequest $request): JsonResponse
    {
        $profile = ProfileSetting::firstOrCreate(['id' => 1], ['editor_name' => 'Alex Mercer']);
        $data = $request->validated();

        $photoPath = FileUploadService::replace(
            $request->file('photo'),
            $profile->photo,
            'profile',
            (bool) ($data['remove_photo'] ?? false)
        );

        $showreelThumbPath = FileUploadService::replace(
            $request->file('showreel_thumbnail'),
            $profile->showreel_thumbnail,
            'showreel',
            (bool) ($data['remove_showreel_thumbnail'] ?? false)
        );

        $showreelUrl = $data['showreel_youtube_url'] ?? $profile->showreel_youtube_url;
        $showreelVideoId = $showreelUrl ? YouTubeService::extractVideoId($showreelUrl) : null;

        $profile->update([
            'editor_name' => $data['editor_name'],
            'tagline' => $data['tagline'] ?? null,
            'photo' => $photoPath,
            'bio' => $data['bio'] ?? null,
            'background' => $data['background'] ?? null,
            'experience' => $data['experience'] ?? null,
            'specialties' => $data['specialties'] ?? $profile->specialties,
            'philosophy' => $data['philosophy'] ?? null,
            'email' => $data['email'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'location' => $data['location'] ?? null,
            'social_links' => $data['social_links'] ?? $profile->social_links,
            'showreel_title' => $data['showreel_title'] ?? null,
            'showreel_description' => $data['showreel_description'] ?? null,
            'showreel_youtube_url' => $showreelUrl,
            'showreel_youtube_video_id' => $showreelVideoId,
            'showreel_thumbnail' => $showreelThumbPath,
        ]);

        return response()->json([
            'message' => 'Profil et Showreel mis à jour avec succès.',
            'data' => new ProfileSettingResource($profile),
        ]);
    }
}
