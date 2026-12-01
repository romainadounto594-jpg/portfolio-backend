<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Services\YouTubeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $categories = Category::all()->keyBy('slug');

        $projects = [
            [
                'title' => 'AURA — Campagne Lancement Horlogerie',
                'category_slug' => 'publicite',
                'description' => 'Spot publicitaire 45s tourné en anamorphique. Montage nerveux, sound design immersif et étalonnage contrasté.',
                'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'project_date' => '2026-09-15',
                'featured' => true,
                'published' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'NEON PULSE — Clip Officiel',
                'category_slug' => 'clips-musicaux',
                'description' => 'Clip musical rythmé à 128 BPM avec transitions morphing sur After Effects et textures pellicule 16mm.',
                'youtube_url' => 'https://youtu.be/LXb3EKWsInQ',
                'project_date' => '2026-08-04',
                'featured' => true,
                'published' => true,
                'display_order' => 2,
            ],
            [
                'title' => 'L’Art du Montage Cinéma — Documentaire',
                'category_slug' => 'videos-youtube',
                'description' => 'Format long YouTube de 18 minutes alliant storytelling immersif, chapitrage motion design et mixage broadcast.',
                'youtube_url' => 'https://www.youtube.com/watch?v=YE7VzlLtp-4',
                'project_date' => '2026-07-12',
                'featured' => false,
                'published' => true,
                'display_order' => 3,
            ],
            [
                'title' => 'SOLARIS FESTIVAL — Aftermovie Officiel',
                'category_slug' => 'evenementiel',
                'description' => 'Aftermovie haute énergie capturant 3 jours de festival : découpe rythmée, drones FPV et sound design live.',
                'youtube_url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                'project_date' => '2026-06-21',
                'featured' => true,
                'published' => true,
                'display_order' => 4,
            ],
            [
                'title' => 'KINETIC TYPE — Identité Visuelle Studio',
                'category_slug' => 'motion-design',
                'description' => 'Pack complet d’habillage typographique dynamique et transitions modulaires pour chaîne créative.',
                'youtube_url' => 'https://www.youtube.com/watch?v=Bey4XXJAqS8',
                'project_date' => '2026-05-10',
                'featured' => false,
                'published' => true,
                'display_order' => 5,
            ],
            [
                'title' => 'ATELIER VÉLOURS — Film Institutionnel',
                'category_slug' => 'films-institutionnels',
                'description' => 'Portrait de savoir-faire artisanal mettant en lumière les gestes, matières et valeurs de la maison.',
                'youtube_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'project_date' => '2026-04-02',
                'featured' => false,
                'published' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($projects as $item) {
            $category = $categories->get($item['category_slug']);
            if (!$category) {
                continue;
            }

            $videoId = YouTubeService::extractVideoId($item['youtube_url']);
            if (!$videoId) {
                continue;
            }

            $slug = Str::slug($item['title']);
            Project::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category_id' => $category->id,
                    'youtube_url' => $item['youtube_url'],
                    'youtube_video_id' => $videoId,
                    'project_date' => $item['project_date'],
                    'featured' => $item['featured'],
                    'published' => $item['published'],
                    'display_order' => $item['display_order'],
                ]
            );
        }
    }
}
