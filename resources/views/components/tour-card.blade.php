@props(['tour', 'locale' => null])

@php
    $locale = $locale ?: app()->getLocale();
    $t = $tour->translate($locale);
    $img = $tour->primaryImage();
    $departure = $tour->departureDestination?->tField('name', '', $locale);
    $catName = $tour->category?->tField('name', '', $locale);
    $url = locale_route('tours.show', ['slug' => $tour->slug], $locale);
    $imgAlt = $tour->coverImageAlt($locale, 1);
@endphp

<article x-reveal class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 flex flex-col">
    <a href="{{ $url }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
        @if($img)
            <x-responsive-image
                :path="$img->image_path"
                :width="$img->image_width"
                :height="$img->image_height"
                :alt="$imgAlt"
                :title="$imgAlt"
                variant="medium"
                sizes="(max-width: 768px) 100vw, 33vw"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/20 to-transparent"></div>
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 text-slate-900 shadow-sm">
                {{ $tour->duration_days }} {{ ui_label('days', 'Days', $locale) }}
            </span>
            @if($catName)
                <span class="px-2.5 py-1 rounded-full text-xs font-bold text-white shadow-sm" style="background-color: var(--theme-primary);">
                    {{ $catName }}
                </span>
            @endif
        </div>
        @if($tour->review_count > 0)
            <div class="absolute bottom-3 left-3 flex items-center gap-1 bg-slate-900/85 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-full border border-white/10 shadow-xs">
                <span class="text-amber-400 font-bold">&#9733;</span>
                <span>{{ number_format($tour->rating_avg, 1) }}</span>
                <span class="text-slate-300 font-normal">({{ $tour->review_count }})</span>
            </div>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        @if($departure)
            <div class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-2">
                <svg class="w-3.5 h-3.5" style="color: var(--theme-accent);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>{{ ui_label('departure_from', 'Departure from', $locale) }} <strong class="text-slate-700">{{ $departure }}</strong></span>
            </div>
        @endif

        <h3 class="font-display text-lg sm:text-xl font-bold text-slate-900 group-hover:text-amber-800 transition-colors line-clamp-2 mb-2 leading-snug">
            <a href="{{ $url }}">{{ $t?->title ?? $tour->slug }}</a>
        </h3>

        @if($t?->subtitle)
            <p class="text-sm text-slate-600 line-clamp-2 mb-4 leading-relaxed">{{ $t->subtitle }}</p>
        @endif

        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <div>
                <span class="block text-[10px] uppercase tracking-widest text-slate-400 font-bold">{{ ui_label('from', 'From', $locale) }}</span>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-extrabold text-slate-900" x-text="$store.currency.format({{ $tour->base_price_usd }})">${{ number_format($tour->base_price_usd, 0) }}</span>
                    <span class="text-xs text-slate-500 font-medium">/ {{ ui_label('per_person', 'person', $locale) }}</span>
                </div>
            </div>
            <a href="{{ $url }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-amber-900/15 hover:shadow-lg hover:shadow-amber-900/25 hover:-translate-y-0.5 active:scale-95 transition-all duration-300 shrink-0" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                <span>{{ ui_label('view_details', 'View Tour', $locale) }}</span>
                <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</article>
