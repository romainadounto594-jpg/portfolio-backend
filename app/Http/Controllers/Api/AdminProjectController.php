<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\FileUploadService;
use App\Services\YouTubeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Project::with('category')
            ->orderBy('display_order')
            ->orderByDesc('created_at');

        if ($search = $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->has('published') && $request->query('published') !== '') {
            $query->where('published', filter_var($request->query('published'), FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);
        $paginated = $query->paginate($perPage);

        return response()->json([
            'data' => ProjectResource::collection($paginated->items()),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $data = $request->validated();
        $videoId = YouTubeService::extractVideoId($data['youtube_url']);

        $thumbnailPath = FileUploadService::replace(
            $request->file('thumbnail'),
            null,
            'thumbnails'
        );

        $slug = $this->uniqueSlug($data['title']);

        $project = Project::create([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'youtube_url' => $data['youtube_url'],
            'youtube_video_id' => $videoId,
            'thumbnail' => $thumbnailPath,
            'project_date' => $data['project_date'] ?? now()->format('Y-m-d'),
            'featured' => (bool) ($data['featured'] ?? false),
            'published' => array_key_exists('published', $data) ? (bool) $data['published'] : true,
            'display_order' => $data['display_order'] ?? ((int) Project::max('display_order') + 1),
        ]);

        $project->load('category');

        return response()->json([
            'message' => 'Réalisation ajoutée avec succès.',
            'data' => new ProjectResource($project),
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        $project->load('category');

        return response()->json([
            'data' => new ProjectResource($project),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $data = $request->validated();
        $videoId = YouTubeService::extractVideoId($data['youtube_url']);

        $thumbnailPath = FileUploadService::replace(
            $request->file('thumbnail'),
            $project->thumbnail,
            'thumbnails',
            (bool) ($data['remove_thumbnail'] ?? false)
        );

        $slug = $project->title !== $data['title']
            ? $this->uniqueSlug($data['title'], $project->id)
            : $project->slug;

        $project->update([
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'youtube_url' => $data['youtube_url'],
            'youtube_video_id' => $videoId,
            'thumbnail' => $thumbnailPath,
            'project_date' => $data['project_date'] ?? $project->project_date,
            'featured' => array_key_exists('featured', $data) ? (bool) $data['featured'] : $project->featured,
            'published' => array_key_exists('published', $data) ? (bool) $data['published'] : $project->published,
            'display_order' => $data['display_order'] ?? $project->display_order,
        ]);

        $project->load('category');

        return response()->json([
            'message' => 'Réalisation mise à jour avec succès.',
            'data' => new ProjectResource($project),
        ]);
    }

    public function destroy(Project $project): JsonResponse
    {
        FileUploadService::delete($project->thumbnail);
        $project->delete();

        return response()->json([
            'message' => 'Réalisation supprimée avec succès.',
        ]);
    }

    public function togglePublish(Project $project): JsonResponse
    {
        $project->update(['published' => !$project->published]);
        $project->load('category');

        return response()->json([
            'message' => $project->published ? 'Réalisation publiée.' : 'Réalisation dépubliée.',
            'data' => new ProjectResource($project),
        ]);
    }

    public function toggleFeatured(Project $project): JsonResponse
    {
        $project->update(['featured' => !$project->featured]);
        $project->load('category');

        return response()->json([
            'message' => $project->featured ? 'Projet mis en avant.' : 'Projet retiré des favoris.',
            'data' => new ProjectResource($project),
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'projet';
        $slug = $base;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
