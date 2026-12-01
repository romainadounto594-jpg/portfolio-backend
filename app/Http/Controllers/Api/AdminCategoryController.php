<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount('projects')
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => CategoryResource::collection($categories),
        ]);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $slug = $this->uniqueSlug($data['name']);

        $category = Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'display_order' => $data['display_order'] ?? ((int) Category::max('display_order') + 1),
        ]);

        $category->loadCount('projects');

        return response()->json([
            'message' => 'Catégorie créée avec succès.',
            'data' => new CategoryResource($category),
        ], 201);
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $data = $request->validated();
        $slug = $category->name !== $data['name']
            ? $this->uniqueSlug($data['name'], $category->id)
            : $category->slug;

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'display_order' => $data['display_order'] ?? $category->display_order,
        ]);

        $category->loadCount('projects');

        return response()->json([
            'message' => 'Catégorie mise à jour avec succès.',
            'data' => new CategoryResource($category),
        ]);
    }

    public function destroy(Request $request, Category $category): JsonResponse
    {
        $projectsCount = $category->projects()->count();

        if ($projectsCount > 0) {
            $reassignTo = $request->query('reassign_to');
            if ($reassignTo && (int) $reassignTo !== $category->id && Category::where('id', $reassignTo)->exists()) {
                $category->projects()->update(['category_id' => (int) $reassignTo]);
            } else {
                return response()->json([
                    'message' => "Impossible de supprimer cette catégorie : {$projectsCount} réalisation(s) y sont rattachées. Réaffectez-les d'abord.",
                ], 422);
            }
        }

        $category->delete();

        return response()->json([
            'message' => 'Catégorie supprimée avec succès.',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'categorie';
        $slug = $base;
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
