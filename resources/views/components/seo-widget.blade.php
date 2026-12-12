@props(['locale', 'seoMeta' => null, 'defaultTitle' => '', 'defaultDesc' => '', 'baseUrl' => ''])

@php
    $kw = old("seo.{$locale}.focus_keyphrase", $seoMeta?->focus_keyphrase ?? '');
    $title = old("seo.{$locale}.meta_title", $seoMeta?->meta_title ?? $defaultTitle);
    $desc = old("seo.{$locale}.meta_description", $seoMeta?->meta_description ?? $defaultDesc);
    $canonical = old("seo.{$locale}.canonical_url", $seoMeta?->canonical_url ?? '');
    $robots = old("seo.{$locale}.robots", $seoMeta?->robots ?? 'index,follow');
    $enableRating = old("seo.{$locale}.enable_rating_snippet", $seoMeta ? (bool) $seoMeta->enable_rating_snippet : true);
    $ratingVal = old("seo.{$locale}.rating_value", $seoMeta?->rating_value ?? '4.9');
    $ratingCnt = old("seo.{$locale}.rating_count", $seoMeta?->rating_count ?? '64');
    $customSchema = old("seo.{$locale}.custom_schema_json", $seoMeta?->custom_schema_json ?? '');
@endphp

<div
    x-data="{
        keyphrase: @js($kw),
        title: @js($title),
        desc: @js($desc),
        enableRating: @js((bool) $enableRating),
        ratingVal: @js($ratingVal ?: '4.9'),
        ratingCnt: @js($ratingCnt ?: '64'),
        customSchema: @js($customSchema ?: ''),
        schemaTab: @js(!empty($customSchema) ? 'custom' : 'auto'),
        get titleLen() { return (this.title || '').length; },
        get descLen() { return (this.desc || '').length; },
        get hasKwInTitle() {
            if (!this.keyphrase) return null;
            return (this.title || '').toLowerCase().includes(this.keyphrase.toLowerCase());
        },
        get hasKwInDesc() {
            if (!this.keyphrase) return null;
            return (this.desc || '').toLowerCase().includes(this.keyphrase.toLowerCase());
        },
        get scoreColor() {
            let pts = 0;
            if (this.titleLen >= 30 && this.titleLen <= 60) pts++;
            if (this.descLen >= 100 && this.descLen <= 160) pts++;
            if (this.hasKwInTitle) pts++;
            if (this.hasKwInDesc) pts++;
            if (pts >= 4) return 'bg-emerald-100 text-emerald-800 border-emerald-300';
            if (pts >= 2) return 'bg-amber-100 text-amber-800 border-amber-300';
            return 'bg-rose-100 text-rose-800 border-rose-300';
        },
        get scoreLabel() {
            let pts = 0;
            if (this.titleLen >= 30 && this.titleLen <= 60) pts++;
            if (this.descLen >= 100 && this.descLen <= 160) pts++;
            if (this.hasKwInTitle) pts++;
            if (this.hasKwInDesc) pts++;
            if (pts >= 4) return 'SEO Good (' + pts + '/4)';
            if (pts >= 2) return 'Needs Improvement (' + pts + '/4)';
            return 'Poor SEO (' + pts + '/4)';
        },
        generateDefaultSchema() {
            const pageTitle = (this.title || @js($defaultTitle) || 'Morocco Tour Experience').replace(/\"/g, '\\\"');
            const pageDesc = (this.desc || @js($defaultDesc) || 'Handcrafted private journey across Morocco.').replace(/\"/g, '\\\"');
            const pageUrl = @js($baseUrl) || window.location.href;
            const rVal = this.ratingVal || '4.9';
            const rCnt = this.ratingCnt || '64';

            this.customSchema = `<script type=\"application/ld+json\">\n{\n  \"@@context\": \"https://schema.org\",\n  \"@@type\": \"Product\",\n  \"name\": \"${pageTitle}\",\n  \"description\": \"${pageDesc}\",\n  \"url\": \"${pageUrl}\",\n  \"brand\": {\n    \"@@type\": \"Brand\",\n    \"name\": \"{site_name}\"\n  },\n  \"aggregateRating\": {\n    \"@@type\": \"AggregateRating\",\n    \"ratingValue\": \"${rVal}\",\n    \"reviewCount\": \"${rCnt}\",\n    \"bestRating\": \"5\",\n    \"worstRating\": \"1\"\n  },\n  \"offers\": {\n    \"@@type\": \"Offer\",\n    \"priceCurrency\": \"USD\",\n    \"price\": \"390.00\",\n    \"availability\": \"https://schema.org/InStock\",\n    \"url\": \"${pageUrl}\"\n  }\n}\n<\/script>`;
            this.schemaTab = 'custom';
        }
    }"
    class="mt-6 rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-5"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h4 class="text-sm font-bold text-slate-900">Yoast-Style SEO &amp; Schema Engine ({{ strtoupper($locale) }})</h4>
            <p class="text-xs text-slate-500">Live SERP preview, Google stars (★★★★★) &amp; full JSON-LD schema builder</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold border" :class="scoreColor" x-text="scoreLabel"></span>
    </div>

    <!-- Google SERP Preview Card With Live Gold Stars -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="text-[11px] text-slate-500 mb-0.5 truncate flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded-full bg-slate-100 flex items-center justify-center text-[9px] font-bold text-slate-600">G</span>
            <span>{{ $baseUrl ?: url('/'.$locale) }}</span>
        </div>
        <div class="text-base font-medium text-[#1a0dab] hover:underline leading-snug truncate cursor-pointer" x-text="title || 'Page Meta Title Preview'"></div>

        <!-- Live Google Star Rating Snippet -->
        <div x-show="enableRating" class="flex items-center gap-1.5 text-xs text-[#70757a] my-1 font-sans">
            <span class="text-amber-500 font-bold" x-text="'Rating: ' + (ratingVal || '4.9')">Rating: 4.9</span>
            <span class="text-amber-400 tracking-tighter text-sm">★★★★★</span>
            <span class="text-slate-500" x-text="'(' + (ratingCnt || '64') + ')'">(64)</span>
            <span class="text-slate-300">•</span>
            <span class="text-slate-500">Price: $$</span>
        </div>

        <div class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="desc || 'Add a compelling meta description (120–160 characters) to improve click-through rates from Google search.'"></div>
    </div>

    <!-- Core SEO Meta Inputs -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Focus Keyphrase</label>
            <input type="text" x-model="keyphrase" name="seo[{{ $locale }}][focus_keyphrase]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" placeholder="e.g. Marrakech to Merzouga Desert Tour">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Robots Meta</label>
            <select name="seo[{{ $locale }}][robots]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="index,follow" @selected($robots === 'index,follow')>index, follow</option>
                <option value="noindex,follow" @selected($robots === 'noindex,follow')>noindex, follow</option>
                <option value="noindex,nofollow" @selected($robots === 'noindex,nofollow')>noindex, nofollow</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                <label>Meta Title</label>
                <span :class="titleLen > 60 ? 'text-rose-600' : (titleLen >= 30 ? 'text-emerald-600' : 'text-amber-600')" x-text="titleLen + ' / 60 chars'"></span>
            </div>
            <input type="text" x-model="title" name="seo[{{ $locale }}][meta_title]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        </div>
        <div class="md:col-span-2">
            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                <label>Meta Description</label>
                <span :class="descLen > 160 ? 'text-rose-600' : (descLen >= 100 ? 'text-emerald-600' : 'text-amber-600')" x-text="descLen + ' / 160 chars'"></span>
            </div>
            <textarea x-model="desc" name="seo[{{ $locale }}][meta_description]" rows="2" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Canonical URL (optional)</label>
            <input type="url" name="seo[{{ $locale }}][canonical_url]" value="{{ $canonical }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" placeholder="https://...">
        </div>
        <div x-data="{ removedOg: false }">
            <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-slate-700">Custom OG Image (auto-WebP)</label>
                @if($seoMeta?->og_image)
                    <button type="button" @click="removedOg = !removedOg" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 underline cursor-pointer" x-text="removedOg ? 'Undo' : 'Remove OG'"></button>
                @endif
            </div>
            @if($seoMeta?->og_image)
                <div x-show="!removedOg" class="relative inline-block my-1.5 group">
                    <img src="{{ webp_url($seoMeta->og_image) }}" alt="OG" class="h-12 rounded-lg border border-slate-200">
                    <button
                        type="button"
                        @click="removedOg = true"
                        class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                        title="Remove OG Image"
                    >
                        &times;
                    </button>
                </div>
                <div x-show="removedOg" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2 py-1 rounded-lg my-1">
                    <span>OG image will be removed on save</span>
                    <button type="button" @click="removedOg = false" class="underline font-semibold cursor-pointer text-slate-700">Undo</button>
                </div>
                <input type="hidden" name="remove_seo_og_image[{{ $locale }}]" :value="removedOg ? '1' : '0'">
            @endif
            <input type="file" name="seo_og_image[{{ $locale }}]" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-200 file:font-semibold">
        </div>
    </div>

    <!-- Schema & Google Star Rating Snippet Controls -->
    <div class="rounded-xl border border-amber-200/80 bg-white p-4 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm">★</span>
                <div>
                    <h5 class="text-xs font-bold text-slate-900">Schema &amp; Google Stars Panel</h5>
                    <p class="text-[11px] text-slate-500">Auto-builder rating controls or custom copy-paste JSON-LD script override</p>
                </div>
            </div>
            <!-- Mode Switcher -->
            <div class="flex p-0.5 bg-slate-100 rounded-lg text-xs font-bold">
                <button
                    type="button"
                    @click="schemaTab = 'auto'"
                    :class="schemaTab === 'auto' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900'"
                    class="px-3 py-1 rounded-md transition-all cursor-pointer"
                >
                    Auto Star Rating
                </button>
                <button
                    type="button"
                    @click="schemaTab = 'custom'"
                    :class="schemaTab === 'custom' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900'"
                    class="px-3 py-1 rounded-md transition-all cursor-pointer"
                >
                    Custom JSON-LD Code
                </button>
            </div>
            <input type="hidden" name="seo[{{ $locale }}][schema_mode]" :value="schemaTab">
        </div>

        <!-- Mode 1: Auto Star Rating Builder -->
        <div x-show="schemaTab === 'auto'" class="space-y-4">
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-xs font-bold text-slate-800 cursor-pointer">
                    <input type="hidden" name="seo[{{ $locale }}][enable_rating_snippet]" value="0">
                    <input
                        type="checkbox"
                        name="seo[{{ $locale }}][enable_rating_snippet]"
                        value="1"
                        x-model="enableRating"
                        class="rounded border-slate-300 text-amber-600 focus:ring-amber-500"
                    >
                    <span>Enable Google Star Rating Snippet (AggregateRating)</span>
                </label>
                <span class="text-[11px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 font-semibold" x-show="enableRating">Active in SERP</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="enableRating">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rating Value (e.g. 4.9)</label>
                    <input
                        type="number"
                        step="0.1"
                        min="1"
                        max="5"
                        name="seo[{{ $locale }}][rating_value]"
                        x-model="ratingVal"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white"
                        placeholder="4.9"
                    >
                    <p class="text-[11px] text-slate-500 mt-1">Leave blank to auto-calculate from reviews or generate realistic 4.8–5.0.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rating Count (e.g. 64)</label>
                    <input
                        type="number"
                        min="1"
                        name="seo[{{ $locale }}][rating_count]"
                        x-model="ratingCnt"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white"
                        placeholder="64"
                    >
                    <p class="text-[11px] text-slate-500 mt-1">Leave blank to auto-calculate from reviews or generate realistic 38–145.</p>
                </div>
            </div>
        </div>

        <!-- Mode 2: Custom JSON-LD Script Override -->
        <div x-show="schemaTab === 'custom'" class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="block text-xs font-bold text-slate-800">Custom JSON-LD Script Override (&lt;script type="application/ld+json"&gt;)</label>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="generateDefaultSchema()"
                        class="px-2.5 py-1 text-xs font-bold rounded-lg bg-amber-500 hover:bg-amber-600 text-white cursor-pointer shadow-xs transition-colors flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Generate Default Product/Star Schema Template</span>
                    </button>
                    <button
                        type="button"
                        @click="customSchema = ''"
                        x-show="customSchema"
                        class="px-2 py-1 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer"
                    >
                        Clear
                    </button>
                </div>
            </div>

            <textarea
                name="seo[{{ $locale }}][custom_schema_json]"
                x-model="customSchema"
                rows="7"
                class="w-full rounded-lg border border-slate-300 p-3 text-xs font-mono bg-slate-900 text-emerald-400 placeholder-slate-500 leading-relaxed"
                placeholder="<!-- Paste complete <script type=&quot;application/ld+json&quot;> or raw JSON-LD here -->&#10;Click 'Generate Default Product/Star Schema Template' above to auto-populate."
            ></textarea>

            <div class="text-[11px] text-slate-500 flex flex-wrap items-center gap-1.5 pt-1">
                <span class="font-semibold text-slate-700">Supported dynamic placeholders:</span>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{site_name}</code>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{page_title}</code>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{page_description}</code>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{current_url}</code>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{rating_value}</code>
                <code class="text-slate-800 bg-slate-100 px-1 py-0.5 rounded">{rating_count}</code>
            </div>
        </div>
    </div>

    <!-- Real-time Checklist -->
    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
        <li class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="titleLen >= 30 && titleLen <= 60 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
            <span>Meta Title length (30–60 chars optimal)</span>
        </li>
        <li class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="descLen >= 100 && descLen <= 160 ? 'bg-emerald-500' : 'bg-amber-500'"></span>
            <span>Meta Description length (100–160 chars optimal)</span>
        </li>
        <li class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="hasKwInTitle === true ? 'bg-emerald-500' : (hasKwInTitle === false ? 'bg-rose-500' : 'bg-slate-300')"></span>
            <span>Focus Keyphrase in Meta Title</span>
        </li>
        <li class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="hasKwInDesc === true ? 'bg-emerald-500' : (hasKwInDesc === false ? 'bg-rose-500' : 'bg-slate-300')"></span>
            <span>Focus Keyphrase in Meta Description</span>
        </li>
    </ul>
</div>
