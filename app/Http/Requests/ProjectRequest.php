<?php

namespace App\Http\Requests;

use App\Services\YouTubeService;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'youtube_url' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (!YouTubeService::extractVideoId((string) $value)) {
                        $fail('Le lien YouTube est invalide. Formats acceptés : youtube.com/watch?v=..., youtu.be/..., youtube.com/shorts/..., youtube.com/embed/...');
                    }
                },
            ],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'project_date' => ['nullable', 'date'],
            'featured' => ['nullable', 'boolean'],
            'published' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
