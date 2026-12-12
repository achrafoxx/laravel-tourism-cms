@extends('layouts.admin')

@section('title', 'Settings, Branding & Toggles')
@section('header', 'Site Settings, Theme Colors, Logos & Feature Toggles')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Brand Identity & Theme Colors -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">1. Brand Identity &amp; One-Click Theme Colors</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Agency / Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Site Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Primary Color (--theme-primary)</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color_primary" value="{{ $settings['color_primary'] ?? '#B45309' }}" class="h-10 w-16 rounded border border-slate-300">
                        <span class="text-xs font-mono text-slate-500">{{ $settings['color_primary'] ?? '#B45309' }}</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Secondary Color (--theme-secondary)</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color_secondary" value="{{ $settings['color_secondary'] ?? '#0F172A' }}" class="h-10 w-16 rounded border border-slate-300">
                        <span class="text-xs font-mono text-slate-500">{{ $settings['color_secondary'] ?? '#0F172A' }}</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Accent Color (--theme-accent)</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color_accent" value="{{ $settings['color_accent'] ?? '#0D9488' }}" class="h-10 w-16 rounded border border-slate-300">
                        <span class="text-xs font-mono text-slate-500">{{ $settings['color_accent'] ?? '#0D9488' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logos & Explicit Dimensions -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">2. Logos, Favicon &amp; Desktop / Mobile Dimensions (Auto-WebP)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-3" x-data="{ removed: false }">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">Main Header Logo</label>
                        @if(!empty($settings['logo_main']))
                            <button type="button" @click="removed = !removed" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 underline cursor-pointer" x-text="removed ? 'Undo Remove' : 'Remove Logo'"></button>
                        @endif
                    </div>
                    @if(!empty($settings['logo_main']))
                        <div x-show="!removed" class="relative inline-block group">
                            <img src="{{ webp_url($settings['logo_main']) }}" alt="Main Logo" class="h-12 object-contain bg-slate-50 p-1.5 rounded-lg border border-slate-200">
                            <button
                                type="button"
                                @click="removed = true"
                                class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                title="Remove Logo"
                            >
                                &times;
                            </button>
                        </div>
                        <div x-show="removed" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-lg">
                            <span>Main logo will be removed on save</span>
                            <button type="button" @click="removed = false" class="underline font-semibold cursor-pointer text-slate-700 hover:text-slate-900">Undo</button>
                        </div>
                        <input type="hidden" name="remove_logo_main" :value="removed ? '1' : '0'">
                    @endif
                    <input type="file" name="logo_main" accept="image/*" class="w-full text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-500">Desktop Width (px)</label>
                            <input type="number" name="logo_main_width" value="{{ $settings['logo_main_width'] ?? 180 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500">Desktop Height (px)</label>
                            <input type="number" name="logo_main_height" value="{{ $settings['logo_main_height'] ?? 48 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500">Mobile Width (px)</label>
                            <input type="number" name="logo_mobile_width" value="{{ $settings['logo_mobile_width'] ?? 140 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500">Mobile Height (px)</label>
                            <input type="number" name="logo_mobile_height" value="{{ $settings['logo_mobile_height'] ?? 38 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                    </div>
                </div>

                <div class="space-y-3" x-data="{ removed: false }">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">White / Footer Logo</label>
                        @if(!empty($settings['logo_footer']))
                            <button type="button" @click="removed = !removed" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 underline cursor-pointer" x-text="removed ? 'Undo Remove' : 'Remove Logo'"></button>
                        @endif
                    </div>
                    @if(!empty($settings['logo_footer']))
                        <div x-show="!removed" class="relative inline-block group">
                            <img src="{{ webp_url($settings['logo_footer']) }}" alt="Footer Logo" class="h-12 object-contain bg-slate-900 p-1.5 rounded-lg border border-slate-700">
                            <button
                                type="button"
                                @click="removed = true"
                                class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                title="Remove Footer Logo"
                            >
                                &times;
                            </button>
                        </div>
                        <div x-show="removed" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-lg">
                            <span>Footer logo will be removed on save</span>
                            <button type="button" @click="removed = false" class="underline font-semibold cursor-pointer text-slate-700 hover:text-slate-900">Undo</button>
                        </div>
                        <input type="hidden" name="remove_logo_footer" :value="removed ? '1' : '0'">
                    @endif
                    <input type="file" name="logo_footer" accept="image/*" class="w-full text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-500">Footer Width (px)</label>
                            <input type="number" name="logo_footer_width" value="{{ $settings['logo_footer_width'] ?? 180 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500">Footer Height (px)</label>
                            <input type="number" name="logo_footer_height" value="{{ $settings['logo_footer_height'] ?? 48 }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="space-y-2" x-data="{ removedFav: false }">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700">Favicon</label>
                            @if(!empty($settings['favicon']))
                                <button type="button" @click="removedFav = !removedFav" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 underline cursor-pointer" x-text="removedFav ? 'Undo' : 'Remove'"></button>
                            @endif
                        </div>
                        @if(!empty($settings['favicon']))
                            <div x-show="!removedFav" class="relative inline-block group">
                                <img src="{{ webp_url($settings['favicon']) }}" alt="Favicon" class="w-10 h-10 object-contain rounded-lg border border-slate-200">
                                <button
                                    type="button"
                                    @click="removedFav = true"
                                    class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                    title="Remove Favicon"
                                >
                                    &times;
                                </button>
                            </div>
                            <div x-show="removedFav" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg">
                                <span>Favicon will be removed</span>
                                <button type="button" @click="removedFav = false" class="underline font-semibold cursor-pointer">Undo</button>
                            </div>
                            <input type="hidden" name="remove_favicon" :value="removedFav ? '1' : '0'">
                        @endif
                        <input type="file" name="favicon" accept="image/*" class="w-full text-xs">
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100" x-data="{ removedOg: false }">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700">Default OG Share Image</label>
                            @if(!empty($settings['default_og_image']))
                                <button type="button" @click="removedOg = !removedOg" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 underline cursor-pointer" x-text="removedOg ? 'Undo' : 'Remove'"></button>
                            @endif
                        </div>
                        @if(!empty($settings['default_og_image']))
                            <div x-show="!removedOg" class="relative inline-block group">
                                <img src="{{ webp_url($settings['default_og_image']) }}" alt="OG" class="h-12 rounded-lg border border-slate-200">
                                <button
                                    type="button"
                                    @click="removedOg = true"
                                    class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                    title="Remove Default OG Image"
                                >
                                    &times;
                                </button>
                            </div>
                            <div x-show="removedOg" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg">
                                <span>Default OG image will be removed</span>
                                <button type="button" @click="removedOg = false" class="underline font-semibold cursor-pointer">Undo</button>
                            </div>
                            <input type="hidden" name="remove_default_og_image" :value="removedOg ? '1' : '0'">
                        @endif
                        <input type="file" name="default_og_image" accept="image/*" class="w-full text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- Global Feature Toggles -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">3. Global Feature Toggles (Enable / Disable Modules)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach([
                    ['module_trip_finder', 'Interactive 30-Second Trip Finder Quiz'],
                    ['module_destinations', 'Programmatic Destination Landing Pages'],
                    ['module_blog', 'Multilingual Travel Blog'],
                    ['module_tailor_made', 'Tailor-Made Tour Request Page'],
                    ['module_reviews', 'Verified Reviews Module'],
                ] as [$key, $label])
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" name="{{ $key }}" value="1" @checked(($settings[$key] ?? '1') === '1') class="rounded text-amber-600 h-4 w-4">
                        <span class="text-sm font-semibold text-slate-800">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Global Contact, Map & Footer -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">4. Contact Info, Map Coordinates &amp; Footer Text</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number (with country code)</label>
                    <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Office Address</label>
                    <input type="text" name="office_address" value="{{ $settings['office_address'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:col-span-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Map Latitude</label>
                        <input type="text" name="map_lat" value="{{ $settings['map_lat'] ?? '31.6295' }}" placeholder="31.6295" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Map Longitude</label>
                        <input type="text" name="map_lng" value="{{ $settings['map_lng'] ?? '-7.9811' }}" placeholder="-7.9811" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Map Zoom Level (10–18)</label>
                        <input type="number" name="map_zoom" value="{{ $settings['map_zoom'] ?? '14' }}" min="5" max="20" placeholder="14" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Map Pin Title &amp; Agency Name Popup</label>
                    <input type="text" name="map_pin_title" value="{{ $settings['map_pin_title'] ?? '' }}" placeholder="Morocco Tours Marrakech Atelier" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Optional Google Maps Embed URL (Iframe src)</label>
                    <input type="text" name="map_embed_url" value="{{ $settings['map_embed_url'] ?? '' }}" placeholder="https://www.google.com/maps/embed?pb=..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                    <p class="text-[11px] text-slate-500 mt-1">If provided, this Google Maps iframe embed will take precedence over the interactive Leaflet map.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Footer About Text</label>
                    <textarea name="footer_about" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ $settings['footer_about'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Footer Copyright</label>
                    <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Payment Gateways -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">5. Stripe &amp; PayPal API Keys</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Stripe Public Key</label>
                    <input type="text" name="stripe_public_key" value="{{ $settings['stripe_public_key'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Stripe Secret Key</label>
                    <input type="password" name="stripe_secret_key" value="{{ $settings['stripe_secret_key'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">PayPal Client ID</label>
                    <input type="text" name="paypal_client_id" value="{{ $settings['paypal_client_id'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">PayPal Secret</label>
                    <input type="password" name="paypal_secret" value="{{ $settings['paypal_secret'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
                </div>
            </div>
        </div>

        <!-- Global Schema Markup & Custom <head> Scripts -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-1">6. Schema Markup &amp; Custom Scripts (Global JSON-LD &amp; &lt;head&gt; Injection)</h2>
                <p class="text-xs text-slate-500">Configure global Organization / TravelAgency structured data, default Google star ratings, and paste custom JSON-LD or analytics tracking scripts.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Agency Brand Name (Schema)</label>
                    <input type="text" name="schema_agency_name" value="{{ $settings['schema_agency_name'] ?? ($settings['site_name'] ?? 'Atlas & Sahara Expeditions') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm" placeholder="e.g. Atlas &amp; Sahara Expeditions">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Schema Type</label>
                    <select name="schema_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        <option value="TravelAgency" @selected(($settings['schema_type'] ?? 'TravelAgency') === 'TravelAgency')>TravelAgency (Recommended)</option>
                        <option value="TouristInformationCenter" @selected(($settings['schema_type'] ?? '') === 'TouristInformationCenter')>TouristInformationCenter</option>
                        <option value="Organization" @selected(($settings['schema_type'] ?? '') === 'Organization')>Organization</option>
                        <option value="LocalBusiness" @selected(($settings['schema_type'] ?? '') === 'LocalBusiness')>LocalBusiness</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Price Range</label>
                    <input type="text" name="schema_price_range" value="{{ $settings['schema_price_range'] ?? '$$' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm" placeholder="e.g. $$ or $$$">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Global Default Rating Value (1.0 – 5.0)</label>
                    <input type="number" step="0.1" min="1" max="5" name="schema_rating_value" value="{{ $settings['schema_rating_value'] ?? '4.9' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm" placeholder="4.9">
                    <p class="text-[11px] text-slate-500 mt-1">Default star rating score used across Organization and auto-fallback schemas.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Global Default Rating Count</label>
                    <input type="number" min="1" name="schema_rating_count" value="{{ $settings['schema_rating_count'] ?? '64' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm" placeholder="64">
                    <p class="text-[11px] text-slate-500 mt-1">Default total review count used across Organization and auto-fallback schemas.</p>
                </div>
            </div>

            <div class="pt-2">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-bold text-slate-700">Global Custom JSON-LD / &lt;head&gt; Code Box</label>
                    <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">Supports Dynamic Placeholders</span>
                </div>
                <p class="text-xs text-slate-500 mb-2">
                    Paste any custom <code>&lt;script type="application/ld+json"&gt;</code>, Google Tag Manager, Search Console meta tag, or schema script. Dynamic placeholders will be automatically replaced with live page data:
                    <span class="font-mono text-slate-800 text-[11px]"><code>{site_name}</code>, <code>{page_title}</code>, <code>{page_description}</code>, <code>{current_url}</code>, <code>{rating_value}</code>, <code>{rating_count}</code></span>.
                </p>
                <textarea name="custom_head_scripts" rows="8" class="w-full rounded-xl border border-slate-300 p-3.5 text-xs font-mono bg-slate-900 text-emerald-400 placeholder-slate-500 leading-relaxed" placeholder="<!-- Paste custom JSON-LD or &lt;head&gt; scripts here -->&#10;&lt;script type=&quot;application/ld+json&quot;&gt;&#10;{&#10;  &quot;@@context&quot;: &quot;https://schema.org&quot;,&#10;  &quot;@@type&quot;: &quot;TravelAgency&quot;,&#10;  &quot;name&quot;: &quot;{site_name}&quot;,&#10;  &quot;url&quot;: &quot;{current_url}&quot;,&#10;  &quot;aggregateRating&quot;: {&#10;    &quot;@@type&quot;: &quot;AggregateRating&quot;,&#10;    &quot;ratingValue&quot;: &quot;{rating_value}&quot;,&#10;    &quot;reviewCount&quot;: &quot;{rating_count}&quot;&#10;  }&#10;}&#10;&lt;/script&gt;">{{ $settings['custom_head_scripts'] ?? '' }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit" class="px-8 py-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm cursor-pointer shadow-sm">
                Save All Settings
            </button>
        </div>
    </form>
@endsection
