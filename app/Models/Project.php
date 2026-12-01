<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'youtube_url',
        'youtube_video_id',
        'thumbnail',
        'project_date',
        'featured',
        'published',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'project_date' => 'date:Y-m-d',
            'featured' => 'boolean',
            'published' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
