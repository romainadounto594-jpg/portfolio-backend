<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'Montage vidéo', 'type' => 'skill', 'description' => 'Rythme narratif, découpage dynamique et montage multi-caméras.', 'level' => 98, 'icon' => 'Scissors', 'display_order' => 1],
            ['name' => 'Étalonnage', 'type' => 'skill', 'description' => 'Color grading cinématographique, gestion LOG/RAW et harmonies colorimétriques.', 'level' => 94, 'icon' => 'Palette', 'display_order' => 2],
            ['name' => 'Motion Design', 'type' => 'skill', 'description' => 'Titres animés, transitions sur-mesure et compositing 2D/3D.', 'level' => 90, 'icon' => 'Sparkles', 'display_order' => 3],
            ['name' => 'Sound Design', 'type' => 'skill', 'description' => 'Mixage audio, bruitages immersifs, spatialisation et mastering.', 'level' => 92, 'icon' => 'Volume2', 'display_order' => 4],
            ['name' => 'Storytelling', 'type' => 'skill', 'description' => 'Structure dramatique, émotion et rétention d’audience.', 'level' => 96, 'icon' => 'Film', 'display_order' => 5],
            ['name' => 'Réalisation audiovisuelle', 'type' => 'skill', 'description' => 'Direction artistique, cadrage et supervision de post-production.', 'level' => 88, 'icon' => 'Clapperboard', 'display_order' => 6],
            ['name' => 'Montage publicitaire', 'type' => 'skill', 'description' => 'Spots percutants optimisés pour TV, cinéma et réseaux sociaux.', 'level' => 95, 'icon' => 'Megaphone', 'display_order' => 7],
            ['name' => 'Montage de clips musicaux', 'type' => 'skill', 'description' => 'Synchronisation rythmique, effets visuels et esthétique urbaine/cinéma.', 'level' => 93, 'icon' => 'Music', 'display_order' => 8],

            ['name' => 'Adobe Premiere Pro', 'type' => 'software', 'description' => 'Montage principal & workflows proxy haute performance', 'level' => 98, 'icon' => 'Pr', 'display_order' => 1],
            ['name' => 'Adobe After Effects', 'type' => 'software', 'description' => 'Motion design, tracking, rotoscopie & VFX', 'level' => 92, 'icon' => 'Ae', 'display_order' => 2],
            ['name' => 'DaVinci Resolve', 'type' => 'software', 'description' => 'Étalonnage professionnel, nodes & gestion colorimétrique ACES', 'level' => 95, 'icon' => 'Dr', 'display_order' => 3],
            ['name' => 'CapCut', 'type' => 'software', 'description' => 'Formats courts verticaux, sous-titrage dynamique & réactivité', 'level' => 94, 'icon' => 'Cc', 'display_order' => 4],
        ];

        foreach ($skills as $item) {
            Skill::updateOrCreate(
                ['name' => $item['name'], 'type' => $item['type']],
                $item
            );
        }
    }
}
