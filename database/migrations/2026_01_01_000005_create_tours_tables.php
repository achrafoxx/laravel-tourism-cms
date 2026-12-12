<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('departure_destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->unsignedInteger('duration_days')->default(1);
            $table->unsignedInteger('duration_nights')->default(0);
            $table->json('travel_styles')->nullable();
            $table->json('group_types')->nullable();
            $table->unsignedInteger('max_group_size')->default(12);
            $table->decimal('base_price_usd', 10, 2)->default(0);
            $table->string('booking_mode')->default('both');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->decimal('rating_avg', 3, 2)->default(5.00);
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamps();
        });

        Schema::create('destination_tour', function (Blueprint $table): void {
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->primary(['destination_id', 'tour_id']);
        });

        Schema::create('tour_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->longText('overview')->nullable();
            $table->json('highlights')->nullable();
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->string('best_time_to_visit')->nullable();
            $table->string('expected_temperature')->nullable();
            $table->text('quick_packing_tip')->nullable();
            $table->string('departure_info')->nullable();
            $table->timestamps();

            $table->unique(['tour_id', 'locale']);
        });

        Schema::create('tour_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('image_width')->default(1200);
            $table->unsignedInteger('image_height')->default(800);
            $table->string('alt_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('tour_itineraries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('day_number')->default(1);
            $table->string('image_path')->nullable();
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_itinerary_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_itinerary_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('overnight')->nullable();
            $table->string('meals')->nullable();
            $table->timestamps();

            $table->unique(['tour_itinerary_id', 'locale'], 'ti_trans_itinerary_locale_unique');
        });

        Schema::create('tour_faqs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_faq_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_faq_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 10)->index();
            $table->string('question');
            $table->text('answer');
            $table->timestamps();

            $table->unique(['tour_faq_id', 'locale'], 'tf_trans_faq_locale_unique');
        });

        Schema::create('tour_route_points', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('stop_name');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_pricing_tiers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('min_people');
            $table->unsignedInteger('max_people');
            $table->decimal('price_per_person_usd', 10, 2);
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_pricing_tiers');
        Schema::dropIfExists('tour_route_points');
        Schema::dropIfExists('tour_faq_translations');
        Schema::dropIfExists('tour_faqs');
        Schema::dropIfExists('tour_itinerary_translations');
        Schema::dropIfExists('tour_itineraries');
        Schema::dropIfExists('tour_images');
        Schema::dropIfExists('tour_translations');
        Schema::dropIfExists('destination_tour');
        Schema::dropIfExists('tours');
    }
};
