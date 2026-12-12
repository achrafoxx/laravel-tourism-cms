<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->unsignedInteger('banner_width')->nullable()->default(1600)->change();
            $table->unsignedInteger('banner_height')->nullable()->default(600)->change();
        });

        Schema::table('destinations', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->nullable()->default(1200)->change();
            $table->unsignedInteger('image_height')->nullable()->default(800)->change();
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->nullable()->default(800)->change();
            $table->unsignedInteger('image_height')->nullable()->default(600)->change();
        });

        Schema::table('blog_posts', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->nullable()->default(1200)->change();
            $table->unsignedInteger('image_height')->nullable()->default(800)->change();
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->unsignedInteger('banner_width')->default(1600)->change();
            $table->unsignedInteger('banner_height')->default(600)->change();
        });

        Schema::table('destinations', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->default(1200)->change();
            $table->unsignedInteger('image_height')->default(800)->change();
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->default(800)->change();
            $table->unsignedInteger('image_height')->default(600)->change();
        });

        Schema::table('blog_posts', function (Blueprint $table): void {
            $table->unsignedInteger('image_width')->default(1200)->change();
            $table->unsignedInteger('image_height')->default(800)->change();
        });
    }
};
