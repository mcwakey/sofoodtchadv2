{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach($urls as $entry)
    <url>
        <loc>{{ $entry['loc'] }}</loc>
        @foreach(['fr', 'en', 'ar'] as $locale)
            <xhtml:link rel="alternate" hreflang="{{ $locale }}" href="{{ $entry['loc'] }}{{ str_contains($entry['loc'], '?') ? '&amp;' : '?' }}lang={{ $locale }}" />
        @endforeach
        @if($entry['updated'])<lastmod>{{ $entry['updated']->toAtomString() }}</lastmod>@endif
    </url>
@endforeach
</urlset>
