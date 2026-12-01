<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'portfolio_name' => $this->portfolio_name,
            'logo_url' => $this->logo ? asset('storage/' . $this->logo) : null,
            'favicon_url' => $this->favicon ? asset('storage/' . $this->favicon) : null,
            'email' => $this->email,
            'whatsapp' => $this->whatsapp,
            'social_links' => $this->social_links ?? [],
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];
    }
}
