<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestimonialRequest;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;

class AdminTestimonialController extends Controller
{
    public function index(): JsonResponse
    {
        $testimonials = Testimonial::orderBy('display_order')
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'data' => TestimonialResource::collection($testimonials),
        ]);
    }

    public function store(TestimonialRequest $request): JsonResponse
    {
        $data = $request->validated();
        $photoPath = FileUploadService::replace($request->file('client_photo'), null, 'testimonials');

        $testimonial = Testimonial::create([
            'client_name' => $data['client_name'],
            'client_photo' => $photoPath,
            'comment' => $data['comment'],
            'service_type' => $data['service_type'],
            'published' => array_key_exists('published', $data) ? (bool) $data['published'] : true,
            'display_order' => $data['display_order'] ?? ((int) Testimonial::max('display_order') + 1),
        ]);

        return response()->json([
            'message' => 'Témoignage ajouté avec succès.',
            'data' => new TestimonialResource($testimonial),
        ], 201);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $data = $request->validated();
        $photoPath = FileUploadService::replace(
            $request->file('client_photo'),
            $testimonial->client_photo,
            'testimonials',
            (bool) ($data['remove_client_photo'] ?? false)
        );

        $testimonial->update([
            'client_name' => $data['client_name'],
            'client_photo' => $photoPath,
            'comment' => $data['comment'],
            'service_type' => $data['service_type'],
            'published' => array_key_exists('published', $data) ? (bool) $data['published'] : $testimonial->published,
            'display_order' => $data['display_order'] ?? $testimonial->display_order,
        ]);

        return response()->json([
            'message' => 'Témoignage mis à jour avec succès.',
            'data' => new TestimonialResource($testimonial),
        ]);
    }

    public function destroy(Testimonial $testimonial): JsonResponse
    {
        FileUploadService::delete($testimonial->client_photo);
        $testimonial->delete();

        return response()->json([
            'message' => 'Témoignage supprimé avec succès.',
        ]);
    }

    public function togglePublish(Testimonial $testimonial): JsonResponse
    {
        $testimonial->update(['published' => !$testimonial->published]);

        return response()->json([
            'message' => $testimonial->published ? 'Témoignage publié.' : 'Témoignage masqué.',
            'data' => new TestimonialResource($testimonial),
        ]);
    }
}
