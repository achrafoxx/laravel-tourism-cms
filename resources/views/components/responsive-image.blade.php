@props([
    'path' => null,
    'width' => 1200,
    'height' => 800,
    'alt' => '',
    'title' => null,
    'variant' => 'large',
    'sizes' => '(max-width: 768px) 100vw, 50vw',
    'priority' => false,
    'class' => '',
])

@php
    $src = \App\Services\ImageOptimizationService::variantUrl($path, $variant);
    $srcset = \App\Services\ImageOptimizationService::srcset($path, (int) $width);
    $titleAttr = $title ?? ($alt !== '' ? $alt : null);
@endphp

@if($src)
    <img
        src="{{ $src }}"
        @if($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
        width="{{ $width }}"
        height="{{ $height }}"
        alt="{{ $alt }}"
        @if($titleAttr) title="{{ $titleAttr }}" @endif
        @if($priority)
            loading="eager"
            fetchpriority="high"
            decoding="sync"
        @else
            loading="lazy"
            decoding="async"
        @endif
        {{ $attributes->merge(['class' => $class]) }}
    >
@endif
