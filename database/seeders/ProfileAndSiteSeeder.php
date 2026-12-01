<?php

namespace Database\Seeders;

use App\Models\ProfileSetting;
use App\Models\SiteSetting;
use App\Services\YouTubeService;
use Illuminate\Database\Seeder;

class ProfileAndSiteSeeder extends Seeder
{
    public function run(): void
    {
        $showreelUrl = 'https://www.youtube.com/watch?v=aqz-KE-bpKQ';

        ProfileSetting::firstOrCreate(
            ['id' => 1],
            [
                'editor_name' => 'ADJOVI Stachyst Roséusse',
                'tagline' => 'Je transforme vos idées en expériences visuelles captivantes.',
                'photo' => 'profile/roseusse-profile.jpg',
                'bio' => "Monteur vidéo indépendant & étalonneur, j'accompagne les marques, artistes et créateurs dans la conception de films à fort impact émotionnel et visuel.",
                'background' => "Passionné par la post-production cinématographique et la narration visuelle, j'ai développé une approche hybride mêlant rigueur narrative, rythme publicitaire et esthétique cinéma.",
                'experience' => 'Monteur Vidéo & Étalonneur Indépendant',
                'specialties' => [
                    'Films publicitaires & campagnes de marque',
                    'Clips musicaux & direction artistique',
                    'Étalonnage cinéma sur DaVinci Resolve',
                    'Sound design & narration rythmée',
                ],
                'philosophy' => "Chaque coupe est une intention. Un bon montage ne se contente pas d'assembler des plans : il sculpte le temps, amplifie l'émotion et donne une signature mémorable à votre message.",
                'email' => 'contact@roseusse-studio.com',
                'whatsapp' => '+2290157749084',
                'location' => 'Bénin — Disponible à l’international',
                'social_links' => [
                    'youtube' => 'https://www.youtube.com',
                    'instagram' => 'https://www.instagram.com',
                    'tiktok' => 'https://www.tiktok.com',
                    'facebook' => 'https://www.facebook.com',
                ],
                'showreel_title' => 'Showreel 2026 — Direction Artistique & Montage',
                'showreel_description' => 'Une sélection condensée de mes meilleurs montages publicitaires, clips musicaux et étalonnages cinéma.',
                'showreel_youtube_url' => $showreelUrl,
                'showreel_youtube_video_id' => YouTubeService::extractVideoId($showreelUrl),
            ]
        );

        SiteSetting::firstOrCreate(
            ['id' => 1],
            [
                'portfolio_name' => 'ROSÉUSSE',
                'email' => 'contact@roseusse-studio.com',
                'whatsapp' => '+2290157749084',
                'social_links' => [
                    'youtube' => 'https://www.youtube.com',
                    'instagram' => 'https://www.instagram.com',
                    'tiktok' => 'https://www.tiktok.com',
                    'facebook' => 'https://www.facebook.com',
                ],
                'meta_title' => 'ADJOVI Stachyst Roséusse — Monteur Vidéo & Étalonneur Indépendant',
                'meta_description' => 'Portfolio professionnel de ADJOVI Stachyst Roséusse : montage vidéo, étalonnage DaVinci Resolve, motion design et réalisation audiovisuelle.',
            ]
        );
    }
}
