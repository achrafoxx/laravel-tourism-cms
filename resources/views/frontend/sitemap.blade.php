{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach($languages as $lang)
    <url>
        <loc>{{ route('home', ['locale' => $lang->code]) }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('home', ['locale' => $alt->code]) }}" />
        @endforeach
    </url>
    @foreach(['tours.index', 'pages.about', 'pages.contact'] as $staticRoute)
    <url>
        <loc>{{ route($staticRoute, ['locale' => $lang->code]) }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route($staticRoute, ['locale' => $alt->code]) }}" />
        @endforeach
    </url>
    @endforeach
    @if(cms_feature('module_tailor_made'))
    <url>
        <loc>{{ route('pages.tailor_made', ['locale' => $lang->code]) }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('pages.tailor_made', ['locale' => $alt->code]) }}" />
        @endforeach
    </url>
    @endif
    @foreach($tours as $tour)
    <url>
        <loc>{{ route('tours.show', ['locale' => $lang->code, 'slug' => $tour->slug]) }}</loc>
        <lastmod>{{ $tour->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('tours.show', ['locale' => $alt->code, 'slug' => $tour->slug]) }}" />
        @endforeach
    </url>
    @endforeach
    @foreach($destinations as $dest)
    <url>
        <loc>{{ route('destinations.show', ['locale' => $lang->code, 'slug' => $dest->slug]) }}</loc>
        <lastmod>{{ $dest->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('destinations.show', ['locale' => $alt->code, 'slug' => $dest->slug]) }}" />
        @endforeach
    </url>
    <url>
        <loc>{{ route('destinations.tours_from', ['locale' => $lang->code, 'slug' => $dest->slug]) }}</loc>
        <lastmod>{{ $dest->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.85</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('destinations.tours_from', ['locale' => $alt->code, 'slug' => $dest->slug]) }}" />
        @endforeach
    </url>
    @endforeach
    @foreach($categories as $cat)
    <url>
        <loc>{{ route('categories.show', ['locale' => $lang->code, 'slug' => $cat->slug]) }}</loc>
        <lastmod>{{ $cat->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach
    @foreach($posts as $post)
    <url>
        <loc>{{ route('blog.show', ['locale' => $lang->code, 'slug' => $post->slug]) }}</loc>
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        @foreach($languages as $alt)
            <xhtml:link rel="alternate" hreflang="{{ $alt->code }}" href="{{ route('blog.show', ['locale' => $alt->code, 'slug' => $post->slug]) }}" />
        @endforeach
    </url>
    @endforeach
@endforeach
</urlset>
