<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table): void {
            $table->id();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('image_width')->nullable()->default(1600);
            $table->unsignedInteger('image_height')->nullable()->default(900);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('hero_slide_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hero_slide_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_url')->nullable();
            $table->timestamps();

            $table->unique(['hero_slide_id', 'locale']);
        });

        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('template')->default('custom');
            $table->string('banner_image')->nullable();
            $table->unsignedInteger('banner_width')->nullable()->default(1600);
            $table->unsignedInteger('banner_height')->nullable()->default(600);
            $table->string('secondary_image')->nullable();
            $table->unsignedInteger('secondary_width')->nullable();
            $table->unsignedInteger('secondary_height')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('page_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('banner_title');
            $table->text('banner_subtitle')->nullable();
            $table->longText('content')->nullable();
            $table->json('sections_data')->nullable();
            $table->timestamps();

            $table->unique(['page_id', 'locale']);
        });

        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('type')->default('builtin');
            $table->string('background_style')->default('white');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('homepage_section_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('homepage_section_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->longText('content')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_url')->nullable();
            $table->timestamps();

            $table->unique(['homepage_section_id', 'locale'], 'hs_trans_section_locale_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_section_translations');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('page_translations');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('hero_slide_translations');
        Schema::dropIfExists('hero_slides');
    }
};
