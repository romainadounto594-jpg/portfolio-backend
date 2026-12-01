<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'editor_name',
        'tagline',
        'photo',
        'bio',
        'background',
        'experience',
        'specialties',
        'philosophy',
        'email',
        'whatsapp',
        'location',
        'social_links',
        'showreel_title',
        'showreel_description',
        'showreel_youtube_url',
        'showreel_youtube_video_id',
        'showreel_thumbnail',
    ];

    protected function casts(): array
    {
        return [
            'specialties' => 'array',
            'social_links' => 'array',
        ];
    }
}
