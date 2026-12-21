{{--
    Case study SEO head tags: description, canonical, Open Graph, Twitter,
    hero image preload and JSON-LD structured data (one @graph per page).

    Usage:
        @include('partials.case-study-seo')                          listing page
        @include('partials.case-study-seo', ['slug' => 'scribe-ai'])  detail page

    All values come from config/case_studies.php.
--}}
@php
    $csConfig = config('case_studies');
    $csSite = rtrim($csConfig['site_url'], '/');
    $csAbs = fn (string $path) => $csSite . '/' . ltrim($path, '/');

    $csListing = $csConfig['listing'];
    $csListingUrl = $csAbs($csListing['path']);
    $csItem = isset($slug) ? $csConfig['items'][$slug] : null;

    $csOrganization = [
        '@type' => 'Organization',
        '@id' => $csSite . '/#organization',
        'name' => $csConfig['organization']['name'],
        'url' => $csConfig['organization']['url'],
        'logo' => [
            '@type' => 'ImageObject',
            'url' => $csAbs($csConfig['organization']['logo']),
        ],
    ];

    if ($csItem) {
        $csUrl = $csAbs($csItem['path']);
        $csTitle = $csItem['title'];
        $csDescription = $csItem['description'];
        $csImage = $csItem['hero'];
        $csImageAlt = $csItem['headline'];
        $csOgType = 'article';

        $csGraph = [
            [
                '@type' => 'WebPage',
                '@id' => $csUrl . '#webpage',
                'url' => $csUrl,
                'name' => $csTitle,
                'description' => $csDescription,
                'inLanguage' => 'en',
                'isPartOf' => ['@id' => $csListingUrl . '#webpage'],
                'breadcrumb' => ['@id' => $csUrl . '#breadcrumb'],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $csAbs($csImage['src'])],
            ],
            [
                '@type' => 'Article',
                '@id' => $csUrl . '#article',
                'headline' => $csItem['headline'],
                'description' => $csDescription,
                'articleSection' => $csItem['category'],
                'image' => [
                    $csAbs($csItem['hero']['src']),
                    $csAbs($csItem['card']['image']['src']),
                ],
                'datePublished' => $csItem['date'],
                'author' => ['@id' => $csSite . '/#organization'],
                'publisher' => ['@id' => $csSite . '/#organization'],
                'mainEntityOfPage' => ['@id' => $csUrl . '#webpage'],
                'inLanguage' => 'en',
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $csUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $csSite . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $csListing['heading'], 'item' => $csListingUrl],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $csItem['name'], 'item' => $csUrl],
                ],
            ],
            $csOrganization,
        ];
    } else {
        $csUrl = $csListingUrl;
        $csTitle = $csListing['title'];
        $csDescription = $csListing['description'];
        $csImage = $csListing['image'];
        $csImageAlt = $csListing['image_alt'];
        $csOgType = 'website';

        $csListItems = [];
        $csPosition = 1;
        foreach ($csConfig['items'] as $csEntry) {
            $csListItems[] = [
                '@type' => 'ListItem',
                'position' => $csPosition++,
                'name' => $csEntry['headline'],
                'url' => $csAbs($csEntry['path']),
            ];
        }

        $csGraph = [
            [
                '@type' => 'CollectionPage',
                '@id' => $csUrl . '#webpage',
                'url' => $csUrl,
                'name' => $csTitle,
                'description' => $csDescription,
                'inLanguage' => 'en',
                'breadcrumb' => ['@id' => $csUrl . '#breadcrumb'],
                'mainEntity' => ['@id' => $csUrl . '#itemlist'],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $csAbs($csImage['src'])],
                'publisher' => ['@id' => $csSite . '/#organization'],
            ],
            [
                '@type' => 'ItemList',
                '@id' => $csUrl . '#itemlist',
                'name' => $csListing['heading'],
                'numberOfItems' => count($csListItems),
                'itemListElement' => $csListItems,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $csUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $csSite . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $csListing['heading'], 'item' => $csUrl],
                ],
            ],
            $csOrganization,
        ];
    }

    $csSchema = ['@context' => 'https://schema.org', '@graph' => $csGraph];
@endphp
    <meta name="description" content="{{ $csDescription }}">
    <link rel="canonical" href="{{ $csUrl }}">
    <meta property="og:title" content="{{ $csTitle }}">
    <meta property="og:description" content="{{ $csDescription }}">
    <meta property="og:url" content="{{ $csUrl }}">
    <meta property="og:type" content="{{ $csOgType }}">
    <meta property="og:site_name" content="{{ $csConfig['organization']['name'] }}">
    <meta property="og:image" content="{{ $csAbs($csImage['src']) }}">
    <meta property="og:image:width" content="{{ $csImage['width'] }}">
    <meta property="og:image:height" content="{{ $csImage['height'] }}">
    <meta property="og:image:type" content="image/webp">
    <meta property="og:image:alt" content="{{ $csImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $csTitle }}">
    <meta name="twitter:description" content="{{ $csDescription }}">
    <meta name="twitter:image" content="{{ $csAbs($csImage['src']) }}">
    <meta name="twitter:image:alt" content="{{ $csImageAlt }}">
    {{-- The hero is a CSS background image, so preload it to make it the first image fetched (LCP). --}}
    {{-- Phones get the 1280px "-m" version (swapped in by casestudy.css below 768px), so each screen size preloads only its own file. --}}
    @php($csHeroMobile = preg_replace('/\.webp$/i', '-m.webp', $csImage['src']))
    @if (is_file(public_path($csHeroMobile)))
    <link rel="preload" as="image" href="{{ asset($csHeroMobile) }}" media="(max-width: 767.98px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset($csImage['src']) }}" media="(min-width: 768px)" fetchpriority="high">
    @else
    <link rel="preload" as="image" href="{{ asset($csImage['src']) }}" fetchpriority="high">
    @endif
    <script type="application/ld+json">{!! json_encode($csSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
