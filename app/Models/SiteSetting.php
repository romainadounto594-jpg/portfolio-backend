<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_name',
        'logo',
        'favicon',
        'email',
        'whatsapp',
        'social_links',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }
}
