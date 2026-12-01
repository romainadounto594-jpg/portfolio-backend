<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Http\Resources\ProjectResource;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $latestProjects = Project::with('category')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $latestMessages = ContactMessage::orderByDesc('created_at')
            ->limit(5)
            ->get();

        return response()->json([
            'stats' => [
                'total_projects' => Project::count(),
                'published_projects' => Project::where('published', true)->count(),
                'total_categories' => Category::count(),
                'total_testimonials' => Testimonial::count(),
                'published_testimonials' => Testimonial::where('published', true)->count(),
                'total_messages' => ContactMessage::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'latest_projects' => ProjectResource::collection($latestProjects),
            'latest_messages' => ContactMessageResource::collection($latestMessages),
        ]);
    }
}
