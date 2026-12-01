<?php

namespace App\Http\Resources;

use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'portfolio_name' => $this->portfolio_name,
            'logo_url' => FileUploadService::url($this->logo),
            'favicon_url' => FileUploadService::url($this->favicon),
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'social_links' => $this->social_links ?? [],
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];
    }
}
