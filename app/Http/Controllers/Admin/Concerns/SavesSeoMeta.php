<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Services\ImageOptimizationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait SavesSeoMeta
{
    protected function syncSeoMeta(Model $model, Request $request, ImageOptimizationService $imageService): void
    {
        $seoData = $request->input('seo', []);
        $languages = site_cache()->languages();

        foreach ($languages as $lang) {
            $code = $lang->code;
            $localeSeo = $seoData[$code] ?? [];
            $existing = $model->seoMetas()->where('locale', $code)->first();

            $ogImagePath = $existing?->og_image;
            $ogWidth = $existing?->og_image_width;
            $ogHeight = $existing?->og_image_height;

            if ($request->input("remove_seo_og_image.{$code}") === '1') {
                $imageService->deleteImage($ogImagePath);
                $ogImagePath = null;
                $ogWidth = null;
                $ogHeight = null;
            }

            if ($request->hasFile("seo_og_image.{$code}")) {
                $imageService->deleteImage($ogImagePath);
                $processed = $imageService->processUpload($request->file("seo_og_image.{$code}"), 'seo', 1200, false);
                $ogImagePath = $processed['path'];
                $ogWidth = $processed['width'];
                $ogHeight = $processed['height'];
            }

            $schemaMode = $localeSeo['schema_mode'] ?? null;
            $customSchema = null;
            if ($schemaMode === 'custom' || ($schemaMode === null && ! empty($localeSeo['custom_schema_json']))) {
                $customSchema = isset($localeSeo['custom_schema_json']) && trim((string) $localeSeo['custom_schema_json']) !== '' ? trim((string) $localeSeo['custom_schema_json']) : null;
            }

            $model->seoMetas()->updateOrCreate(
                ['locale' => $code],
                [
                    'focus_keyphrase' => $localeSeo['focus_keyphrase'] ?? null,
                    'meta_title' => $localeSeo['meta_title'] ?? null,
                    'meta_description' => $localeSeo['meta_description'] ?? null,
                    'canonical_url' => $localeSeo['canonical_url'] ?? null,
                    'og_image' => $ogImagePath,
                    'og_image_width' => $ogWidth,
                    'og_image_height' => $ogHeight,
                    'robots' => $localeSeo['robots'] ?? 'index,follow',
                    'enable_rating_snippet' => ! empty($localeSeo['enable_rating_snippet']),
                    'rating_value' => isset($localeSeo['rating_value']) && $localeSeo['rating_value'] !== '' ? (float) $localeSeo['rating_value'] : null,
                    'rating_count' => isset($localeSeo['rating_count']) && $localeSeo['rating_count'] !== '' ? (int) $localeSeo['rating_count'] : null,
                    'custom_schema_json' => $customSchema,
                ],
            );
        }
    }
}
