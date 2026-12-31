{{-- In two pieces: where PHP's short_open_tag is on, the whole tag would be read as PHP --}}
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($pages as [$name, $params, $updated, $image])
@foreach (['bn', 'en'] as $locale)
<url><loc>{{ lroute($name, $params, $locale) }}</loc>@if ($updated)<lastmod>{{ $updated->toDateString() }}</lastmod>@endif<xhtml:link rel="alternate" hreflang="bn" href="{{ lroute($name, $params, 'bn') }}"/><xhtml:link rel="alternate" hreflang="en" href="{{ lroute($name, $params, 'en') }}"/><xhtml:link rel="alternate" hreflang="x-default" href="{{ lroute($name, $params, 'bn') }}"/>@if ($image)<image:image><image:loc>{{ url($image) }}</image:loc></image:image>@endif</url>
@endforeach
@endforeach
</urlset>
