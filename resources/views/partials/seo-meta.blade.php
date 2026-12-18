{{--
    Partial SEO bersama untuk /news, /news/all, dan /news/{slug}.
    Dipanggil di dalam <head>:

    @include('partials.seo-meta', [
        'seoTitle'       => '...',            // wajib
        'seoDescription' => '...',            // wajib
        'seoCanonical'   => url('/news'),     // wajib
        'seoType'        => 'website',        // 'website' | 'article'
        'seoImage'       => null,             // URL absolut; default logo JACOS
        'seoImageAlt'    => null,
        'seoRobots'      => null,             // default: index, follow
        'seoKeywords'    => [],               // array
        'ogTitle' / 'ogDescription' / 'twTitle' / 'twDescription' => opsional
        'seoPublished' / 'seoModified'        => Carbon (khusus article)
        'seoSection'     => null,             // kategori (khusus article)
        'seoTags'        => [],               // (khusus article)
    ])
--}}
@php
    $__type   = $seoType ?? 'website';
    $__image  = $seoImage ?? asset('Asset/LOGO-JACOS.png');
    $__ogT    = $ogTitle ?? $seoTitle;
    $__ogD    = $ogDescription ?? $seoDescription;
    $__twT    = $twTitle ?? $__ogT;
    $__twD    = $twDescription ?? $__ogD;
    $__robots = $seoRobots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    // Keyword halaman + keyword global dari admin (Content Management → SEO Keywords).
    $__kw     = collect($seoKeywords ?? [])
        ->merge(\App\Models\SiteSetting::seoKeywords())
        ->map(fn ($k) => trim((string) $k))
        ->filter()
        ->unique(fn ($k) => mb_strtolower($k))
        ->implode(', ');
@endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ $__robots }}">
    @if($__kw !== '')
    <meta name="keywords" content="{{ $__kw }}">
    @endif
    <link rel="canonical" href="{{ $seoCanonical }}">

    <meta property="og:site_name" content="Jakarta Cosmopolite Islamic School (JACOS)">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $__type }}">
    <meta property="og:title" content="{{ $__ogT }}">
    <meta property="og:description" content="{{ $__ogD }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $__image }}">
    @if(!empty($seoImageAlt))
    <meta property="og:image:alt" content="{{ $seoImageAlt }}">
    @endif
    @if($__type === 'article')
        @if(!empty($seoPublished))
    <meta property="article:published_time" content="{{ $seoPublished->toIso8601String() }}">
        @endif
        @if(!empty($seoModified))
    <meta property="article:modified_time" content="{{ $seoModified->toIso8601String() }}">
        @endif
        @if(!empty($seoSection))
    <meta property="article:section" content="{{ $seoSection }}">
        @endif
        @foreach(($seoTags ?? []) as $__tag)
    <meta property="article:tag" content="{{ $__tag }}">
        @endforeach
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $__twT }}">
    <meta name="twitter:description" content="{{ $__twD }}">
    <meta name="twitter:image" content="{{ $__image }}">
    @if(!empty($seoImageAlt))
    <meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
    @endif
