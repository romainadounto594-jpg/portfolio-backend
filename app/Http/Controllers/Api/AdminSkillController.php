<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkillRequest;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;

class AdminSkillController extends Controller
{
    public function index(): JsonResponse
    {
        $skills = Skill::orderBy('type')->orderBy('display_order')->get();

        return response()->json([
            'data' => SkillResource::collection($skills),
        ]);
    }

    public function store(SkillRequest $request): JsonResponse
    {
        $data = $request->validated();
        $skill = Skill::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'level' => $data['level'] ?? 90,
            'icon' => $data['icon'] ?? null,
            'display_order' => $data['display_order'] ?? ((int) Skill::where('type', $data['type'])->max('display_order') + 1),
        ]);

        return response()->json([
            'message' => 'Compétence ajoutée avec succès.',
            'data' => new SkillResource($skill),
        ], 201);
    }

    public function update(SkillRequest $request, Skill $skill): JsonResponse
    {
        $data = $request->validated();
        $skill->update([
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'level' => $data['level'] ?? $skill->level,
            'icon' => $data['icon'] ?? $skill->icon,
            'display_order' => $data['display_order'] ?? $skill->display_order,
        ]);

        return response()->json([
            'message' => 'Compétence mise à jour avec succès.',
            'data' => new SkillResource($skill),
        ]);
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json([
            'message' => 'Compétence supprimée avec succès.',
        ]);
    }
}
