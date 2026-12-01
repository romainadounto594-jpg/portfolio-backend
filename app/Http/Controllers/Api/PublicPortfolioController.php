<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ContactMessageResource;
use App\Http\Resources\ProfileSettingResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SiteSettingResource;
use App\Http\Resources\SkillResource;
use App\Http\Resources\TestimonialResource;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicPortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        $siteSettings = SiteSetting::first();
        $profile = ProfileSetting::first();

        $categories = Category::query()
            ->withCount(['projects as published_projects_count' => fn ($q) => $q->where('published', true)])
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $skills = Skill::where('type', 'skill')->orderBy('display_order')->get();
        $software = Skill::where('type', 'software')->orderBy('display_order')->get();

        $testimonials = Testimonial::where('published', true)
            ->orderBy('display_order')
            ->orderByDesc('created_at')
            ->get();

        $featuredProjects = Project::with('category')
            ->where('published', true)
            ->where('featured', true)
            ->orderBy('display_order')
            ->orderByDesc('project_date')
            ->limit(6)
            ->get();

        return response()->json([
            'site_settings' => $siteSettings ? new SiteSettingResource($siteSettings) : null,
            'profile' => $profile ? new ProfileSettingResource($profile) : null,
            'categories' => CategoryResource::collection($categories),
            'skills' => SkillResource::collection($skills),
            'software' => SkillResource::collection($software),
            'testimonials' => TestimonialResource::collection($testimonials),
            'featured_projects' => ProjectResource::collection($featuredProjects),
        ]);
    }

    public function projects(Request $request): JsonResponse
    {
        $query = Project::with('category')
            ->where('published', true)
            ->orderByDesc('featured')
            ->orderBy('display_order')
            ->orderByDesc('project_date')
            ->orderByDesc('id');

        if ($categorySlug = $request->query('category')) {
            if ($categorySlug !== 'all') {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            }
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->query('per_page', 9), 1), 36);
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

    public function contact(ContactMessageRequest $request): JsonResponse
    {
        $message = ContactMessage::create($request->validated());

        return response()->json([
            'message' => 'Votre message a bien été envoyé. Je vous répondrai dans les plus brefs délais.',
            'data' => new ContactMessageResource($message),
        ], 201);
    }

    public function sitemap(): Response
    {
        $frontendUrl = rtrim((string) env('FRONTEND_URL', config('app.url')), '/');
        $projects = Project::where('published', true)->orderByDesc('updated_at')->get();

        $urls = [
            ['loc' => $frontendUrl . '/', 'priority' => '1.0'],
            ['loc' => $frontendUrl . '/#showreel', 'priority' => '0.9'],
            ['loc' => $frontendUrl . '/#realisations', 'priority' => '0.9'],
            ['loc' => $frontendUrl . '/#apropos', 'priority' => '0.8'],
            ['loc' => $frontendUrl . '/#competences', 'priority' => '0.8'],
            ['loc' => $frontendUrl . '/#contact', 'priority' => '0.8'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url><loc>" . htmlspecialchars($u['loc']) . "</loc><priority>{$u['priority']}</priority></url>\n";
        }
        foreach ($projects as $project) {
            $lastmod = $project->updated_at?->toAtomString() ?? now()->toAtomString();
            $xml .= "  <url><loc>" . htmlspecialchars($frontendUrl . '/?project=' . $project->slug) . "</loc><lastmod>{$lastmod}</lastmod><priority>0.7</priority></url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
