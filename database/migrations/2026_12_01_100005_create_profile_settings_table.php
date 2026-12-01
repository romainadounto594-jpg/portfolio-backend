<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_settings', function (Blueprint $table) {
            $table->id();
            $table->string('editor_name');
            $table->string('tagline')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->text('background')->nullable();
            $table->string('experience')->nullable();
            $table->json('specialties')->nullable();
            $table->text('philosophy')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('location')->nullable();
            $table->json('social_links')->nullable();
            $table->string('showreel_title')->nullable();
            $table->text('showreel_description')->nullable();
            $table->string('showreel_youtube_url')->nullable();
            $table->string('showreel_youtube_video_id', 32)->nullable();
            $table->string('showreel_thumbnail')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_settings');
    }
};
