<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Publicité', 'description' => 'Films publicitaires, spots de marque et campagnes digitales.', 'display_order' => 1],
            ['name' => 'Clips musicaux', 'description' => 'Clips musicaux narratifs, esthétiques et rythmés.', 'display_order' => 2],
            ['name' => 'Vidéos YouTube', 'description' => 'Formats créateurs, documentaires YouTube et vlogs cinématiques.', 'display_order' => 3],
            ['name' => 'Événementiel', 'description' => 'Aftermovies de festivals, conférences, mariages haut de gamme et lancements.', 'display_order' => 4],
            ['name' => 'Motion Design', 'description' => 'Animations typographiques, habillages graphiques et VFX légers.', 'display_order' => 5],
            ['name' => 'Films institutionnels', 'description' => 'Films corporate, portraits d’entreprise et présentations de marque.', 'display_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'display_order' => $cat['display_order'],
                ]
            );
        }
    }
}
