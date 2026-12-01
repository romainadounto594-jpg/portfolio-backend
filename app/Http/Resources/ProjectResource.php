<?php

namespace App\Http\Resources;

use App\Services\FileUploadService;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $customThumbnailUrl = FileUploadService::url($this->thumbnail);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'youtube_url' => $this->youtube_url,
            'youtube_video_id' => $this->youtube_video_id,
            'youtube_embed_url' => YouTubeService::embedUrl($this->youtube_video_id),
            'thumbnail_url' => $customThumbnailUrl ?: YouTubeService::defaultThumbnailUrl($this->youtube_video_id),
            'custom_thumbnail_url' => $customThumbnailUrl,
            'project_date' => $this->project_date?->format('Y-m-d'),
            'featured' => (bool) $this->featured,
            'published' => (bool) $this->published,
            'display_order' => $this->display_order,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
