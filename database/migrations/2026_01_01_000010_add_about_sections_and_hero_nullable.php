<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table): void {
            $table->string('image_path')->nullable()->change();
            $table->unsignedInteger('image_width')->nullable()->change();
            $table->unsignedInteger('image_height')->nullable()->change();
        });

        Schema::table('pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('pages', 'secondary_image')) {
                $table->string('secondary_image')->nullable()->after('banner_height');
                $table->unsignedInteger('secondary_width')->nullable()->after('secondary_image');
                $table->unsignedInteger('secondary_height')->nullable()->after('secondary_width');
            }
        });

        Schema::table('page_translations', function (Blueprint $table): void {
            if (! Schema::hasColumn('page_translations', 'sections_data')) {
                $table->json('sections_data')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table): void {
            $table->string('image_path')->nullable(false)->change();
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn(['secondary_image', 'secondary_width', 'secondary_height']);
        });

        Schema::table('page_translations', function (Blueprint $table): void {
            $table->dropColumn(['sections_data']);
        });
    }
};
