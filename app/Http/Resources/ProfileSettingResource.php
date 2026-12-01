<?php

namespace App\Http\Resources;

use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $showreelVideoId = $this->showreel_youtube_video_id;
        $showreelCustomThumb = $this->showreel_thumbnail ? asset('storage/' . $this->showreel_thumbnail) : null;

        return [
            'id' => $this->id,
            'editor_name' => $this->editor_name,
            'tagline' => $this->tagline,
            'photo_url' => $this->photo ? asset('storage/' . $this->photo) : null,
            'bio' => $this->bio,
            'background' => $this->background,
            'experience' => $this->experience,
            'specialties' => $this->specialties ?? [],
            'philosophy' => $this->philosophy,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'location' => $this->location,
            'social_links' => $this->social_links ?? [],
            'showreel_title' => $this->showreel_title,
            'showreel_description' => $this->showreel_description,
            'showreel_youtube_url' => $this->showreel_youtube_url,
            'showreel_youtube_video_id' => $showreelVideoId,
            'showreel_youtube_embed_url' => $showreelVideoId ? YouTubeService::embedUrl($showreelVideoId) : null,
            'showreel_thumbnail_url' => $showreelCustomThumb ?: ($showreelVideoId ? YouTubeService::defaultThumbnailUrl($showreelVideoId) : null),
            'showreel_custom_thumbnail_url' => $showreelCustomThumb,
        ];
    }
}
