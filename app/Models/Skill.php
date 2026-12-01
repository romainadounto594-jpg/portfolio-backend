<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'level',
        'icon',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'display_order' => 'integer',
        ];
    }
}
