@php
    $seoPath = trim(request()->path(), '/');
    $seoDefaults = config('seo.default', []);
    $seoPage = config('seo.pages.' . $seoPath, []);
    $seo = array_merge($seoDefaults, $seoPage);

    // Canonical URLs use the non-www HTTPS hostname consistently.
    $canonicalPath = $seoPath === '' ? '' : '/' . $seoPath;
    $canonicalUrl = 'https://kaninfos.com' . $canonicalPath;

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'KAN Infocom',
        'url' => 'https://kaninfos.com/',
        'description' => 'KAN Infocom is a multi-technology IT solutions provider delivering business intelligence, data integration, cloud services, staffing and HR technology solutions.',
        'email' => 'connect@kaninfos.com',
        'telephone' => '+91 96644 44786',
    ];

    $pageSchema = null;
    if (($seo['schema_type'] ?? '') === 'WebSite') {
        $pageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'KAN Infocom',
            'url' => 'https://kaninfos.com/',
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'KAN Infocom',
                'url' => 'https://kaninfos.com/',
            ],
        ];
    } elseif (($seo['schema_type'] ?? '') === 'Service') {
        $pageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $seo['service_name'] ?? $seo['title'],
            'description' => $seo['description'],
            'url' => $canonicalUrl,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'KAN Infocom',
                'url' => 'https://kaninfos.com/',
            ],
            'areaServed' => ['IN', 'AE', 'US'],
        ];
    } elseif (($seo['schema_type'] ?? '') === 'ContactPage') {
        $pageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => $seo['title'],
            'url' => $canonicalUrl,
            'about' => [
                '@type' => 'Organization',
                'name' => 'KAN Infocom',
                'url' => 'https://kaninfos.com/',
                'email' => 'connect@kaninfos.com',
                'telephone' => '+91 96644 44786',
            ],
        ];
    } else {
        $pageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $seo['title'],
            'description' => $seo['description'],
            'url' => $canonicalUrl,
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'KAN Infocom',
                'url' => 'https://kaninfos.com/',
            ],
        ];
    }
@endphp

<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}">
<meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:site_name" content="KAN Infocom">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $canonicalUrl }}">

<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $seo['title'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">

<script type="application/ld+json">@json($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
