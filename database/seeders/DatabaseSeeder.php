<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            SkillSeeder::class,
            ProfileAndSiteSeeder::class,
        ]);

        if (!app()->environment('production')) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
