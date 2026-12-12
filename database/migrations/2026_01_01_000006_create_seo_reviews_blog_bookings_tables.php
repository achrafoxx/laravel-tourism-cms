<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $table): void {
            $table->id();
            $table->morphs('seoable');
            $table->string('locale', 10)->index();
            $table->string('focus_keyphrase')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();
            $table->unsignedInteger('og_image_width')->nullable();
            $table->unsignedInteger('og_image_height')->nullable();
            $table->string('robots')->default('index,follow');
            $table->timestamps();

            $table->unique(['seoable_type', 'seoable_id', 'locale'], 'seo_metas_morph_locale_unique');
        });

        Schema::create('reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reviewer_name');
            $table->string('country_name')->default('United States');
            $table->string('country_flag', 10)->default('us');
            $table->string('platform')->default('tripadvisor');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('title')->nullable();
            $table->text('comment');
            $table->date('travel_date')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('author_name')->default('Editorial Team');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('image_width')->nullable()->default(1200);
            $table->unsignedInteger('image_height')->nullable()->default(800);
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('blog_post_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_post_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('category_name')->nullable();
            $table->timestamps();

            $table->unique(['blog_post_id', 'locale']);
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('reference')->unique();
            $table->string('type')->default('tour_inquiry');
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone')->nullable();
            $table->string('customer_country')->nullable();
            $table->date('travel_date')->nullable();
            $table->unsignedInteger('adults')->default(2);
            $table->unsignedInteger('children')->default(0);
            $table->unsignedInteger('duration_days')->nullable();
            $table->string('budget_range')->nullable();
            $table->json('destinations_interest')->nullable();
            $table->text('special_requests')->nullable();
            $table->string('currency_code', 10)->default('USD');
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->string('payment_method')->default('inquiry');
            $table->string('payment_status')->default('pending');
            $table->string('status')->default('new')->index();
            $table->string('locale', 10)->default('en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('blog_post_translations');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('seo_metas');
    }
};
