<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => site_cache()->settings(),
        ]);
    }

    public function update(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'logo_main' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml', 'max:8192'],
            'logo_footer' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml', 'max:8192'],
            'favicon' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/x-icon,image/vnd.microsoft.icon,image/svg+xml', 'max:2048'],
            'default_og_image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:8192'],
        ]);

        $textKeys = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'color_primary' => 'theme',
            'color_secondary' => 'theme',
            'color_accent' => 'theme',
            'logo_main_width' => 'branding',
            'logo_main_height' => 'branding',
            'logo_mobile_width' => 'branding',
            'logo_mobile_height' => 'branding',
            'logo_footer_width' => 'branding',
            'logo_footer_height' => 'branding',
            'whatsapp_number' => 'contact',
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'office_address' => 'contact',
            'map_lat' => 'contact',
            'map_lng' => 'contact',
            'map_zoom' => 'contact',
            'map_pin_title' => 'contact',
            'map_embed_url' => 'contact',
            'footer_about' => 'footer',
            'footer_copyright' => 'footer',
            'stripe_public_key' => 'payments',
            'stripe_secret_key' => 'payments',
            'paypal_client_id' => 'payments',
            'paypal_secret' => 'payments',
            'paypal_mode' => 'payments',
            'schema_agency_name' => 'schema',
            'schema_type' => 'schema',
            'schema_rating_value' => 'schema',
            'schema_rating_count' => 'schema',
            'schema_price_range' => 'schema',
            'custom_head_scripts' => 'schema',
        ];

        foreach ($textKeys as $key => $group) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => (string) $request->input($key, ''), 'group' => $group],
            );
        }

        $toggles = [
            'module_trip_finder',
            'module_destinations',
            'module_blog',
            'module_tailor_made',
            'module_reviews',
        ];

        foreach ($toggles as $toggle) {
            Setting::query()->updateOrCreate(
                ['key' => $toggle],
                ['value' => $request->boolean($toggle) ? '1' : '0', 'group' => 'features'],
            );
        }

        $imageFields = [
            'logo_main' => ['folder' => 'branding', 'maxWidth' => 600, 'group' => 'branding'],
            'logo_footer' => ['folder' => 'branding', 'maxWidth' => 600, 'group' => 'branding'],
            'favicon' => ['folder' => 'branding', 'maxWidth' => 128, 'group' => 'branding'],
            'default_og_image' => ['folder' => 'seo', 'maxWidth' => 1200, 'group' => 'seo'],
        ];

        foreach ($imageFields as $field => $config) {
            if ($request->boolean("remove_{$field}")) {
                $existing = Setting::query()->where('key', $field)->value('value');
                if ($existing) {
                    $imageService->deleteImage($existing);
                    Setting::query()->where('key', $field)->update(['value' => '']);
                }
            }

            if ($request->hasFile($field)) {
                $existing = Setting::query()->where('key', $field)->value('value');
                if ($existing) {
                    $imageService->deleteImage($existing);
                }
                $processed = $imageService->processUpload($request->file($field), $config['folder'], $config['maxWidth'], false);
                Setting::query()->updateOrCreate(
                    ['key' => $field],
                    ['value' => $processed['path'], 'group' => $config['group']],
                );
            }
        }

        site_cache()->forgetSettings();

        return back()->with('success', 'Site settings, branding & feature toggles updated.');
    }
}
