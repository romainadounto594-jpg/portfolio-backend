<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'client_photo',
        'comment',
        'service_type',
        'published',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'display_order' => 'integer',
        ];
    }
}
