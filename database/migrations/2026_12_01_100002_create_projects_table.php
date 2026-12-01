<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('youtube_url');
            $table->string('youtube_video_id', 32)->index();
            $table->string('thumbnail')->nullable();
            $table->date('project_date')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->boolean('published')->default(true)->index();
            $table->integer('display_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
