<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 32)->default('skill')->index(); // 'skill' | 'software'
            $table->string('description')->nullable();
            $table->unsignedTinyInteger('level')->nullable();
            $table->string('icon')->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
