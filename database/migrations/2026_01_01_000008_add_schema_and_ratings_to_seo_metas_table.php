<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seo_metas', function (Blueprint $table): void {
            $table->boolean('enable_rating_snippet')->default(true)->after('robots');
            $table->decimal('rating_value', 3, 2)->nullable()->after('enable_rating_snippet');
            $table->unsignedInteger('rating_count')->nullable()->after('rating_value');
            $table->longText('custom_schema_json')->nullable()->after('rating_count');
        });
    }

    public function down(): void
    {
        Schema::table('seo_metas', function (Blueprint $table): void {
            $table->dropColumn([
                'enable_rating_snippet',
                'rating_value',
                'rating_count',
                'custom_schema_json',
            ]);
        });
    }
};
