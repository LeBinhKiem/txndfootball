@extends('sell::layouts.master')

@php
    $matchSections = [
        'schedule' => ['label' => site_t('Lịch thi đấu'), 'icon' => 'fa-regular fa-calendar-days'],
        'result' => ['label' => site_t('Kết quả'), 'icon' => 'fa-solid fa-futbol'],
        'rank' => ['label' => site_t('Bảng xếp hạng'), 'icon' => 'fa-solid fa-ranking-star'],
    ];
    $breadcrumbs = [['name' => site_t('Trang chủ'), 'url' => route('get.sell.index')]];
    if ($position !== 'schedule') {
        $breadcrumbs[] = ['name' => site_t('Trận đấu'), 'url' => route('get.match.schedule')];
    }
    $breadcrumbs[] = ['name' => $matchSections[$position]['label'], 'url' => $matchCanonical];

    $socialTitle = $matchPageTitle . ' | Thép Xanh Nam Định FC';
    $socialImage = asset('images/background_home.jpg');
    $matchSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [],
    ];
    foreach ($breadcrumbs as $index => $breadcrumb) {
        $matchSchema['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $breadcrumb['name'],
            'item' => $breadcrumb['url'],
        ];
    }
@endphp

@section('title', $matchPageTitle)
@section('meta_description', $matchDescription)
@section('canonical', $matchCanonical)
@section('robots', !empty($matchNoIndex) ? 'noindex, follow' : 'index, follow, max-image-preview:large')

@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $socialTitle }}">
    <meta property="og:description" content="{{ $matchDescription }}">
    <meta property="og:url" content="{{ $matchCanonical }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:alt" content="{{ site_t('Đội Thép Xanh Nam Định tại sân vận động Thiên Trường') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $socialTitle }}">
    <meta name="twitter:description" content="{{ $matchDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="{{ site_t('Đội Thép Xanh Nam Định tại sân vận động Thiên Trường') }}">
    <script type="application/ld+json">{!! json_encode($matchSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/matches.css') }}?v={{ filemtime(public_path('css/matches.css')) }}">
@endsection

@section('content')
    <div class="club-matches">
        <header class="club-matches-hero">
            <div class="container">
                <nav class="club-matches-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        @foreach($breadcrumbs as $breadcrumb)
                            @if($loop->last)
                                <li aria-current="page">{{ $breadcrumb['name'] }}</li>
                            @else
                                <li><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['name'] }}</a></li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
                <h1>{{ $matchHeading }}</h1>
                <p>{{ $matchIntro }}</p>
            </div>
        </header>

        <div class="club-matches-nav">
            <nav class="container" aria-label="{{ site_t('Điều hướng trận đấu') }}">
                <ul>
                    @foreach($matchSections as $key => $section)
                        <li>
                            <a href="{{ route('get.match.' . $key) }}" @if($position === $key) aria-current="page" @endif>
                                <i class="{{ $section['icon'] }}" aria-hidden="true"></i>
                                {{ $section['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="container club-matches-content">
            @yield('match_content')
            <p class="club-matches-source">
                {{ site_t('Dữ liệu từ') }} <a href="{{ $matchSource }}">Fstats</a>
            </p>
        </div>
    </div>
@endsection
