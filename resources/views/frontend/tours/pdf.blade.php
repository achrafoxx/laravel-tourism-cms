<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <title>{{ $translation?->title ?? $tour->slug }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 3px solid {{ $settings['color_primary'] ?? '#B45309' }}; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: {{ $settings['color_primary'] ?? '#B45309' }}; }
        .title { font-size: 20px; font-weight: bold; color: #0f172a; margin: 8px 0 4px; }
        .meta { font-size: 11px; color: #475569; }
        .section-title { font-size: 14px; font-weight: bold; color: {{ $settings['color_secondary'] ?? '#0F172A' }}; margin: 18px 0 8px; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; }
        .day-box { margin-bottom: 12px; padding: 10px; background: #f8fafc; border-left: 3px solid {{ $settings['color_primary'] ?? '#B45309' }}; }
        .day-title { font-weight: bold; font-size: 13px; margin-bottom: 4px; }
        ul { margin: 4px 0 10px; padding-left: 18px; }
        .footer { margin-top: 24px; padding-top: 10px; border-top: 1px solid #cbd5e1; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ $settings['site_name'] ?? 'Morocco Tours' }}</div>
        <div class="title">{{ $translation?->title ?? $tour->slug }}</div>
        <div class="meta">
            {{ $tour->duration_days }} {{ ui_label('days', 'Days', $locale) }} / {{ $tour->duration_nights }} {{ ui_label('nights', 'Nights', $locale) }}
            &bull; {{ ui_label('from', 'From', $locale) }} ${{ number_format($tour->base_price_usd, 0) }} USD
            @if($tour->departureDestination)
                &bull; {{ ui_label('departure_from', 'Departure from', $locale) }} {{ $tour->departureDestination->tField('name', '', $locale) }}
            @endif
        </div>
    </div>

    @if($translation?->overview)
        <div class="section-title">{{ ui_label('overview', 'Tour Overview', $locale) }}</div>
        <div>{!! clean_html($translation->overview) !!}</div>
    @endif

    @if($tour->itineraries->isNotEmpty())
        <div class="section-title">{{ ui_label('itinerary', 'Day-by-Day Itinerary', $locale) }}</div>
        @foreach($tour->itineraries as $day)
            @php $dt = $day->translate($locale); @endphp
            <div class="day-box">
                <div class="day-title">{{ ui_label('day', 'Day', $locale) }} {{ $day->day_number }}: {{ $dt?->title }}</div>
                <div>{!! clean_html($dt?->description) !!}</div>
                @if($dt?->overnight || $dt?->meals)
                    <div class="meta" style="margin-top: 4px;">
                        @if($dt?->overnight) {{ ui_label('overnight', 'Overnight', $locale) }}: {{ $dt->overnight }} @endif
                        @if($dt?->meals) &bull; {{ ui_label('meals', 'Meals', $locale) }}: {{ $dt->meals }} @endif
                    </div>
                @endif
            </div>
        @endforeach
    @endif

    <div class="section-title">{{ ui_label('included', 'Included', $locale) }} &amp; {{ ui_label('excluded', 'Excluded', $locale) }}</div>
    <ul>
        @foreach($translation?->included ?? [] as $inc)
            <li>+ {{ $inc }}</li>
        @endforeach
        @foreach($translation?->excluded ?? [] as $exc)
            <li>- {{ $exc }}</li>
        @endforeach
    </ul>

    <div class="footer">
        {{ $settings['office_address'] ?? '' }} &bull; {{ $settings['contact_email'] ?? '' }} &bull; {{ $settings['contact_phone'] ?? '' }}
    </div>
</body>
</html>
