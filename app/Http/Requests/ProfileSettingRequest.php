<?php

namespace App\Http\Requests;

use App\Services\YouTubeService;
use Illuminate\Foundation\Http\FormRequest;

class ProfileSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'editor_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'background' => ['nullable', 'string', 'max:3000'],
            'experience' => ['nullable', 'string', 'max:255'],
            'specialties' => ['nullable', 'array'],
            'specialties.*' => ['string', 'max:255'],
            'philosophy' => ['nullable', 'string', 'max:3000'],
            'email' => ['nullable', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:200'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'string', 'max:500'],
            'showreel_title' => ['nullable', 'string', 'max:255'],
            'showreel_description' => ['nullable', 'string', 'max:2000'],
            'showreel_youtube_url' => [
                'nullable',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value && !YouTubeService::extractVideoId((string) $value)) {
                        $fail('Le lien YouTube du Showreel est invalide.');
                    }
                },
            ],
            'showreel_thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_showreel_thumbnail' => ['nullable', 'boolean'],
        ];
    }
}
