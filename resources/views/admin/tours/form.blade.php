@extends('layouts.admin')

@section('title', $tour->exists ? 'Edit Tour' : 'Create Tour')
@section('header', $tour->exists ? 'Edit Tour: ' . $tour->tField('title', $tour->slug, 'en') : 'Create New Tour')

@section('content')
    @php
        $langCodes = $languages->pluck('code')->values()->all();
        $initialItineraries = $tour->exists && $tour->itineraries->isNotEmpty()
            ? $tour->itineraries->map(function ($it) use ($languages): array {
                $trans = [];
                foreach ($languages as $l) {
                    $t = $it->translations->firstWhere('locale', $l->code);
                    $trans[$l->code] = [
                        'title' => $t?->title ?? '',
                        'description' => $t?->description ?? '',
                        'overnight' => $t?->overnight ?? '',
                        'meals' => $t?->meals ?? '',
                    ];
                }
                return [
                    'day_number' => $it->day_number,
                    'existing_image' => $it->image_path,
                    'remove_image' => '0',
                    'existing_width' => $it->image_width,
                    'existing_height' => $it->image_height,
                    'translations' => $trans,
                ];
            })->values()->all()
            : [];

        $initialFaqs = $tour->exists && $tour->faqs->isNotEmpty()
            ? $tour->faqs->map(function ($f) use ($languages): array {
                $trans = [];
                foreach ($languages as $l) {
                    $t = $f->translations->firstWhere('locale', $l->code);
                    $trans[$l->code] = ['question' => $t?->question ?? '', 'answer' => $t?->answer ?? ''];
                }
                return ['translations' => $trans];
            })->values()->all()
            : [];

        $initialRoutes = $tour->exists && $tour->routePoints->isNotEmpty()
            ? $tour->routePoints->map(fn ($r) => [
                'stop_name' => $r->stop_name,
                'latitude' => $r->latitude,
                'longitude' => $r->longitude,
                'description' => $r->description ?? '',
                'sort_order' => $r->sort_order,
            ])->values()->all()
            : [];

        $initialTiers = $tour->exists && $tour->pricingTiers->isNotEmpty()
            ? $tour->pricingTiers->map(fn ($p) => [
                'min_people' => $p->min_people,
                'max_people' => $p->max_people,
                'price_per_person_usd' => $p->price_per_person_usd,
                'label' => $p->label ?? '',
            ])->values()->all()
            : [];
    @endphp

    <form
        action="{{ $tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-8"
        x-data="{
            lang: '{{ $langCodes[0] ?? 'en' }}',
            langCodes: @js($langCodes),
            itineraries: @js($initialItineraries),
            faqs: @js($initialFaqs),
            routePoints: @js($initialRoutes),
            pricingTiers: @js($initialTiers),
            addDay() {
                const trans = {};
                this.langCodes.forEach((c) => { trans[c] = { title: '', description: '', overnight: '', meals: '' }; });
                this.itineraries.push({
                    day_number: this.itineraries.length + 1,
                    existing_image: '',
                    existing_width: '',
                    existing_height: '',
                    translations: trans,
                });
            },
            removeDay(idx) {
                this.itineraries.splice(idx, 1);
            },
            addFaq() {
                const trans = {};
                this.langCodes.forEach((c) => { trans[c] = { question: '', answer: '' }; });
                this.faqs.push({ translations: trans });
            },
            removeFaq(idx) {
                this.faqs.splice(idx, 1);
            },
            addRoutePoint() {
                this.routePoints.push({ stop_name: '', latitude: '', longitude: '', description: '', sort_order: this.routePoints.length + 1 });
            },
            removeRoutePoint(idx) {
                this.routePoints.splice(idx, 1);
            },
            addTier() {
                this.pricingTiers.push({ min_people: 2, max_people: 4, price_per_person_usd: 350, label: '' });
            },
            removeTier(idx) {
                this.pricingTiers.splice(idx, 1);
            }
        }"
    >
        @csrf
        @if($tour->exists) @method('PUT') @endif

        <!-- 1. Shared Settings -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            <h2 class="text-base font-bold text-slate-900">1. Shared Tour Configuration (Entered Once)</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold mb-1">URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" placeholder="auto-from-english-title" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($tour->category_id === $cat->id)>{{ $cat->tField('name', $cat->slug, 'en') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Departure City</label>
                    <select name="departure_destination_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">-- Select City --</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" @selected($tour->departure_destination_id === $dest->id)>{{ $dest->tField('name', $dest->slug, 'en') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Duration (Days)</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days', $tour->duration_days ?? 3) }}" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Nights</label>
                    <input type="number" name="duration_nights" value="{{ old('duration_nights', $tour->duration_nights ?? 2) }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Max Group Size</label>
                    <input type="number" name="max_group_size" value="{{ old('max_group_size', $tour->max_group_size ?? 12) }}" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Base Price (USD)</label>
                    <input type="number" step="0.01" name="base_price_usd" value="{{ old('base_price_usd', $tour->base_price_usd ?? 390) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Booking Mode</label>
                    <select name="booking_mode" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="both" @selected(in_array($tour->booking_mode, ['both', ''], true))>Both (Inquiry &amp; Payment)</option>
                        <option value="inquiry_only" @selected(in_array($tour->booking_mode, ['inquiry', 'inquiry_only'], true))>Inquiry Form Only (Quote / Request)</option>
                        <option value="online_payment" @selected(in_array($tour->booking_mode, ['payment', 'online_payment'], true))>Online Payment Only (Stripe / PayPal)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold mb-2">Visited Destinations (for Programmatic Pages)</label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs">
                        @php $visitedIds = $tour->exists ? $tour->destinations->pluck('id')->all() : []; @endphp
                        @foreach($destinations as $dest)
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="visited_destinations[]" value="{{ $dest->id }}" @checked(in_array($dest->id, $visitedIds, true))> {{ $dest->tField('name', $dest->slug, 'en') }}</label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-2">Trip Finder Travel Styles</label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs">
                        @foreach(['desert' => 'Desert & Camels', 'imperial_cities' => 'Imperial Cities', 'mountains' => 'Mountains & Nature', 'mix' => 'Mix of Everything'] as $val => $lbl)
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="travel_styles[]" value="{{ $val }}" @checked(in_array($val, $tour->travel_styles ?? [], true))> {{ $lbl }}</label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-2">Trip Finder Group Types &amp; Flags</label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs mb-3">
                        @foreach(['couple' => 'Couple', 'family' => 'Family', 'friends' => 'Friends', 'solo' => 'Solo'] as $val => $lbl)
                            <label class="flex items-center gap-1.5"><input type="checkbox" name="group_types[]" value="{{ $val }}" @checked(in_array($val, $tour->group_types ?? ['couple', 'family'], true))> {{ $lbl }}</label>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-3 text-xs font-bold pt-2 border-t border-slate-100">
                        <label class="flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($tour->is_featured)> Featured</label>
                        <label class="flex items-center gap-1"><input type="checkbox" name="is_popular" value="1" @checked($tour->is_popular)> Popular</label>
                        <label class="flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($tour->exists ? $tour->is_active : true)> Active</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Tour Hero Slider Gallery (Auto-WebP) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">2. Tour Hero Slider Gallery (Auto-Converted to WebP)</h2>
            <input type="file" name="gallery[]" multiple accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-amber-50 file:text-amber-800 file:font-bold">

            @if($tour->exists && $tour->images->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4 pt-3">
                    @foreach($tour->images as $img)
                        <div class="relative rounded-xl border border-slate-200 p-2.5 bg-slate-50 text-center space-y-2 group">
                            <div class="relative rounded-lg overflow-hidden">
                                <img src="{{ webp_url($img->image_path, 'thumb') }}" alt="Gallery" class="w-full h-24 object-cover">
                                <button
                                    type="submit"
                                    form="delete-img-{{ $img->id }}"
                                    onclick="return confirm('Permanently delete this photo from the tour gallery?')"
                                    class="absolute top-1.5 right-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                    title="Delete Photo"
                                >
                                    &times;
                                </button>
                            </div>
                            <label class="flex items-center justify-center gap-1.5 text-xs font-semibold cursor-pointer">
                                <input type="radio" name="primary_image_id" value="{{ $img->id }}" @checked($img->is_primary) class="text-amber-600 focus:ring-amber-500">
                                <span>{{ $img->is_primary ? 'Cover / Primary' : 'Set as Cover' }}</span>
                            </label>
                            <button
                                type="submit"
                                form="delete-img-{{ $img->id }}"
                                onclick="return confirm('Permanently delete this photo from the tour gallery?')"
                                class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Delete Photo</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- 3. Translatable Content + Seasonal Guide + Yoast SEO (Dynamic Language Tabs) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-3">3. Localized Tour Copy, Seasonal Guide &amp; Yoast SEO</h2>
            <div class="flex gap-2 border-b border-slate-200 mb-5">
                @foreach($languages as $l)
                    <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-4 py-2 text-xs uppercase cursor-pointer">
                        [{{ $l->code }}] {{ $l->name }}
                    </button>
                @endforeach
            </div>

            @foreach($languages as $l)
                @php
                    $t = $tour->translations->firstWhere('locale', $l->code);
                    $seo = $tour->seoMetas->firstWhere('locale', $l->code);
                @endphp
                <div x-show="lang === '{{ $l->code }}'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Tour Title ({{ strtoupper($l->code) }})</label>
                            <input type="text" name="translations[{{ $l->code }}][title]" value="{{ $t?->title }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Subtitle</label>
                            <input type="text" name="translations[{{ $l->code }}][subtitle]" value="{{ $t?->subtitle }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Overview (HTML)</label>
                        <textarea name="translations[{{ $l->code }}][overview]" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $t?->overview }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Highlights (one per line)</label>
                            <textarea name="translations[{{ $l->code }}][highlights_text]" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ implode("\n", $t?->highlights ?? []) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Included (one per line)</label>
                            <textarea name="translations[{{ $l->code }}][included_text]" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ implode("\n", $t?->included ?? []) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Excluded (one per line)</label>
                            <textarea name="translations[{{ $l->code }}][excluded_text]" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ implode("\n", $t?->excluded ?? []) }}</textarea>
                        </div>
                    </div>

                    <!-- Seasonal Guide & Weather Tip -->
                    <div class="p-4 rounded-xl bg-teal-50/50 border border-teal-200 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-teal-900 mb-1">Best Time to Visit</label>
                            <input type="text" name="translations[{{ $l->code }}][best_time_to_visit]" value="{{ $t?->best_time_to_visit }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-900 mb-1">Expected Temperature (°C &amp; °F)</label>
                            <input type="text" name="translations[{{ $l->code }}][expected_temperature]" value="{{ $t?->expected_temperature }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-900 mb-1">Quick Packing Tip</label>
                            <input type="text" name="translations[{{ $l->code }}][quick_packing_tip]" value="{{ $t?->quick_packing_tip }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                    </div>

                    <x-seo-widget :locale="$l->code" :seoMeta="$seo" :defaultTitle="$t?->title" :defaultDesc="$t?->subtitle" :baseUrl="url('/'.$l->code.'/tours/'.($tour->slug ?: 'slug'))" />
                </div>
            @endforeach
        </div>

        <!-- 4. Dynamic Day-by-Day Itinerary Repeater -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">4. Day-by-Day Itinerary Repeater</h2>
                <button type="button" @click="addDay()" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">+ Add Day</button>
            </div>
            <div class="space-y-4">
                <template x-for="(day, idx) in itineraries" :key="idx">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <label class="text-xs font-bold text-slate-700">Day #</label>
                                <input type="number" :name="'itineraries[' + idx + '][day_number]'" x-model="day.day_number" class="w-16 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-sm font-bold">
                                
                                <template x-if="day.existing_image && (!day.remove_image || day.remove_image === '0')">
                                    <div class="inline-flex items-center gap-2 bg-white px-2 py-1 rounded-lg border border-slate-200 shadow-2xs">
                                        <img :src="'/storage/' + day.existing_image" alt="Day photo" class="w-10 h-7 object-cover rounded">
                                        <button
                                            type="button"
                                            @click="day.remove_image = '1'"
                                            class="text-[11px] text-rose-600 hover:text-rose-800 font-bold px-1.5 py-0.5 rounded hover:bg-rose-50 flex items-center gap-1 cursor-pointer"
                                            title="Remove Itinerary Day Photo"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Remove</span>
                                        </button>
                                    </div>
                                </template>

                                <template x-if="day.remove_image === '1'">
                                    <div class="inline-flex items-center gap-1.5 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded">
                                        <span>Photo removed</span>
                                        <button type="button" @click="day.remove_image = '0'" class="underline font-semibold cursor-pointer">Undo</button>
                                    </div>
                                </template>

                                <input type="file" :name="'itineraries[' + idx + '][image]'" accept="image/*" class="text-xs">
                                <input type="hidden" :name="'itineraries[' + idx + '][existing_image]'" :value="day.existing_image">
                                <input type="hidden" :name="'itineraries[' + idx + '][remove_image]'" :value="day.remove_image || '0'">
                                <input type="hidden" :name="'itineraries[' + idx + '][existing_width]'" :value="day.existing_width">
                                <input type="hidden" :name="'itineraries[' + idx + '][existing_height]'" :value="day.existing_height">
                            </div>
                            <button type="button" @click="removeDay(idx)" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Remove Day</button>
                        </div>

                        @foreach($languages as $l)
                            <div x-show="lang === '{{ $l->code }}'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" :name="'itineraries[' + idx + '][translations][{{ $l->code }}][title]'" x-model="day.translations['{{ $l->code }}'].title" placeholder="Day Title ({{ strtoupper($l->code) }})" class="md:col-span-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                <textarea :name="'itineraries[' + idx + '][translations][{{ $l->code }}][description]'" x-model="day.translations['{{ $l->code }}'].description" rows="2" placeholder="Day Description..." class="md:col-span-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm"></textarea>
                                <input type="text" :name="'itineraries[' + idx + '][translations][{{ $l->code }}][overnight]'" x-model="day.translations['{{ $l->code }}].overnight" placeholder="Overnight Stay" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                <input type="text" :name="'itineraries[' + idx + '][translations][{{ $l->code }}][meals]'" x-model="day.translations['{{ $l->code }}'].meals" placeholder="Meals Included" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                        @endforeach
                    </div>
                </template>
            </div>
        </div>

        <!-- 5. Dynamic Route Map Waypoints Repeater -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">5. Interactive Route Waypoints (Animated 4x4 Map)</h2>
                    <p class="text-xs text-slate-500">Add ordered GPS stops (e.g. Marrakech 31.6295, -7.9811 &rarr; Merzouga 31.0802, -4.0134)</p>
                </div>
                <button type="button" @click="addRoutePoint()" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">+ Add Stop</button>
            </div>
            <div class="space-y-2.5">
                <template x-for="(pt, idx) in routePoints" :key="idx">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <input type="number" :name="'route_points[' + idx + '][sort_order]'" x-model="pt.sort_order" class="sm:col-span-1 rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs" placeholder="#">
                        <input type="text" :name="'route_points[' + idx + '][stop_name]'" x-model="pt.stop_name" class="sm:col-span-3 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs" placeholder="Stop Name">
                        <input type="text" :name="'route_points[' + idx + '][latitude]'" x-model="pt.latitude" class="sm:col-span-2 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs" placeholder="Lat (31.6295)">
                        <input type="text" :name="'route_points[' + idx + '][longitude]'" x-model="pt.longitude" class="sm:col-span-2 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs" placeholder="Lng (-7.9811)">
                        <input type="text" :name="'route_points[' + idx + '][description]'" x-model="pt.description" class="sm:col-span-3 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs" placeholder="Popup Description">
                        <button type="button" @click="removeRoutePoint(idx)" class="sm:col-span-1 text-xs font-bold text-rose-600 cursor-pointer">&times;</button>
                    </div>
                </template>
            </div>
        </div>

        <!-- 6. Tour FAQs & Tiered Group Pricing -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">6. Tour FAQs (JSON-LD FAQPage)</h2>
                    <button type="button" @click="addFaq()" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">+ Add FAQ</button>
                </div>
                <div class="space-y-3">
                    <template x-for="(faq, idx) in faqs" :key="idx">
                        <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <div class="flex justify-end"><button type="button" @click="removeFaq(idx)" class="text-xs text-rose-600 font-bold cursor-pointer">Remove</button></div>
                            @foreach($languages as $l)
                                <div x-show="lang === '{{ $l->code }}'" class="space-y-2">
                                    <input type="text" :name="'faqs[' + idx + '][translations][{{ $l->code }}][question]'" x-model="faq.translations['{{ $l->code }}'].question" placeholder="Question ({{ strtoupper($l->code) }})" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                                    <textarea :name="'faqs[' + idx + '][translations][{{ $l->code }}][answer]'" x-model="faq.translations['{{ $l->code }}'].answer" rows="2" placeholder="Answer..." class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs"></textarea>
                                </div>
                            @endforeach
                        </div>
                    </template>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">7. Group Pricing Tiers (USD)</h2>
                    <button type="button" @click="addTier()" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">+ Add Tier</button>
                </div>
                <div class="space-y-2.5">
                    <template x-for="(tier, idx) in pricingTiers" :key="idx">
                        <div class="grid grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                            <input type="number" :name="'pricing_tiers[' + idx + '][min_people]'" x-model="tier.min_people" class="col-span-2 rounded border border-slate-300 bg-white px-2 py-1 text-xs" placeholder="Min">
                            <input type="number" :name="'pricing_tiers[' + idx + '][max_people]'" x-model="tier.max_people" class="col-span-2 rounded border border-slate-300 bg-white px-2 py-1 text-xs" placeholder="Max">
                            <input type="number" step="0.01" :name="'pricing_tiers[' + idx + '][price_per_person_usd]'" x-model="tier.price_per_person_usd" class="col-span-3 rounded border border-slate-300 bg-white px-2 py-1 text-xs" placeholder="USD">
                            <input type="text" :name="'pricing_tiers[' + idx + '][label]'" x-model="tier.label" class="col-span-4 rounded border border-slate-300 bg-white px-2 py-1 text-xs" placeholder="2-4 Travelers">
                            <button type="button" @click="removeTier(idx)" class="col-span-1 text-rose-600 font-bold text-xs cursor-pointer">&times;</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm shadow-md cursor-pointer">
                Save Complete Tour
            </button>
        </div>
    </form>

    @if($tour->exists)
        @foreach($tour->images as $img)
            <form id="delete-img-{{ $img->id }}" action="{{ route('admin.tours.images.destroy', $img) }}" method="POST" class="hidden">
                @csrf @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection
