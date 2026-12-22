{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <!-- Main Home Page -->
    <url>
        <loc>{{ url('/') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', '/') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', '/') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', '/') }}" />
        <lastmod>{{ $dates['home'] }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Services Index -->
    <url>
        <loc>{{ route('services.index') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'services') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'services') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'services') }}" />
        <lastmod>{{ $dates['services'] }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- Single Services -->
    @foreach($services as $service)
    <url>
        <loc>{{ route('services.show', $service->slug) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'services/' . $service->slug) }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'services/' . $service->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'services/' . $service->slug) }}" />
        <lastmod>{{ $service->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Portfolio Gallery -->
    <url>
        <loc>{{ route('portfolio.index') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'portfolio') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'portfolio') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'portfolio') }}" />
        <lastmod>{{ $dates['portfolio'] }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- Single Portfolio Projects -->
    @foreach($portfolios as $portfolio)
    <url>
        <loc>{{ route('portfolio.show', $portfolio->slug) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'portfolio/' . $portfolio->slug) }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'portfolio/' . $portfolio->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'portfolio/' . $portfolio->slug) }}" />
        <lastmod>{{ $portfolio->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Custom Order Page -->
    <url>
        <loc>{{ route('order.create') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'custom-order') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'custom-order') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'custom-order') }}" />
        <lastmod>{{ $dates['order'] }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- About Us Page -->
    <url>
        <loc>{{ route('about') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'about-us') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'about-us') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'about-us') }}" />
        <lastmod>{{ $dates['about'] }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Contact Page -->
    <url>
        <loc>{{ route('contact') }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'contact') }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'contact') }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'contact') }}" />
        <lastmod>{{ $dates['contact'] }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Custom Dynamic Pages -->
    @foreach($pages as $page)
    <url>
        <loc>{{ route('page.show', $page->slug) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ localized_url('ar', 'page/' . $page->slug) }}" />
        <xhtml:link rel="alternate" hreflang="en" href="{{ localized_url('en', 'page/' . $page->slug) }}" />
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ localized_url('ar', 'page/' . $page->slug) }}" />
        <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach
</urlset>
