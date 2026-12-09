{{--
    SEO head tags: description, canonical link and share (Open Graph / Twitter) tags.
    Always points at the live domain (config app.canonical_url), so staging copies
    and URLs with query strings (?product=, filters) are credited to techsomm.in.
    Usage: @include('partials.seo', ['seoTitle' => '...', 'seoDescription' => '...'])
--}}
@php
    $seoBase = rtrim(config('app.canonical_url', 'https://techsomm.in'), '/');
    $seoPath = request()->path();
    $seoCanonical = $seoBase . ($seoPath === '/' ? '/' : '/' . ltrim($seoPath, '/'));
    $seoTitle = $seoTitle ?? 'TechSomm – Wine Recommendation & Wine Recommender';
    $seoDescription = $seoDescription ?? 'TechSomm is your digital sommelier: personalised wine recommendations, easy wine discovery and perfect food pairings.';
    $seoImage = $seoBase . '/assets/images/links/share_preview.jpg';
@endphp
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <meta property="og:site_name" content="TechSomm">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
