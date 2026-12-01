<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_name' => $this->client_name,
            'client_photo_url' => $this->client_photo ? asset('storage/' . $this->client_photo) : null,
            'comment' => $this->comment,
            'service_type' => $this->service_type,
            'published' => (bool) $this->published,
            'display_order' => $this->display_order,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
