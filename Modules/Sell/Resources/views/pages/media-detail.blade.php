@extends('sell::layouts.master')

@php
    $pageTitle = \Illuminate\Support\Str::limit($media->title, 75);
    $pageDescription = site_t('Xem video :title tại thư viện Media Thép Xanh Nam Định FC.', ['title' => \Illuminate\Support\Str::limit($media->title, 105)]);
    $pageUrl = route('get.media.show', $media->id);
    $thumbnailUrl = $media->image ? render_url_upload($media->image) : asset('images/image-default.jpg');
    $publishedAt = $media->created_at ? \Carbon\Carbon::parse($media->created_at, config('app.timezone')) : null;
    $schemaGraph = [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => site_t('Trang chủ'), 'item' => route('get.sell.index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Media', 'item' => route('get.media.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $media->title, 'item' => $pageUrl],
            ],
        ],
    ];
    $schemaGraph[] = array_filter([
        '@type' => 'WebPage',
        '@id' => $pageUrl . '#webpage',
        'url' => $pageUrl,
        'name' => $media->title,
        'description' => $pageDescription,
        'primaryImageOfPage' => $thumbnailUrl,
        'datePublished' => $publishedAt ? $publishedAt->toIso8601String() : null,
    ]);
    $mediaSchema = ['@context' => 'https://schema.org', '@graph' => $schemaGraph];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $pageUrl)
@section('robots', $embedUrl ? 'index, follow, max-image-preview:large' : 'noindex, follow')
@section('head')
    <meta property="og:type" content="{{ $embedUrl ? 'video.other' : 'website' }}">
    <meta property="og:title" content="{{ $media->title }} | Thép Xanh Nam Định FC">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $thumbnailUrl }}">
    @if($embedUrl)
        <meta property="og:video" content="{{ $embedUrl }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $media->title }} | Thép Xanh Nam Định FC">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $thumbnailUrl }}">
    <script type="application/ld+json">{!! json_encode($mediaSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/media.css') }}?v={{ filemtime(public_path('css/media.css')) }}">
@endsection

@section('content')
    <div class="club-media">
        <header class="club-media-hero club-media-hero--detail">
            <div class="container">
                <nav class="club-media-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                        <li><a href="{{ route('get.media.index') }}">Media</a></li>
                        <li aria-current="page">Video</li>
                    </ol>
                </nav>
                <span class="club-media-eyebrow">{{ site_t('Video câu lạc bộ') }}</span>
                <h1>{{ $media->title }}</h1>
                <p>{{ site_t('Khoảnh khắc từ Thép Xanh Nam Định FC.') }}</p>
            </div>
        </header>

        <div class="container club-media-detail">
            <div class="club-media-player">
                @if($embedUrl)
                    <iframe src="{{ $embedUrl }}" title="Video: {{ $media->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                @else
                    <div class="club-media-player__unavailable">{{ site_t('Video này hiện chưa thể phát.') }}</div>
                @endif
            </div>
            <div class="club-media-detail__info">
                <div>
                    <p>{{ site_t('Theo dõi video và khám phá thêm những khoảnh khắc của đội bóng Thành Nam.') }}</p>
                    <a class="club-media-back" href="{{ route('get.media.index') }}">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ site_t('Quay lại thư viện video') }}
                    </a>
                </div>
                @if($publishedAt)
                    <time class="club-media-detail__date" datetime="{{ $publishedAt->toDateString() }}">{{ site_t('Đăng ngày') }} {{ $publishedAt->format('d/m/Y') }}</time>
                @endif
            </div>

            @if($related->isNotEmpty())
                <section class="club-media-related" aria-labelledby="related-media-title">
                    <h2 id="related-media-title">{{ site_t('Video khác') }}</h2>
                    <div class="club-media-grid">
                        @foreach($related as $item)
                            <article class="club-media-card">
                                <a class="club-media-card__image" href="{{ route('get.media.show', $item->id) }}" aria-label="Xem video: {{ $item->title }}">
                                    <img src="{{ $item->image ? render_url_upload($item->image) : asset('images/image-default.jpg') }}"
                                         alt="{{ site_t('Ảnh xem trước video :title', ['title' => $item->title]) }}" width="640" height="360" loading="lazy" decoding="async"
                                         onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                                    <span class="club-media-card__play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                                </a>
                                <div class="club-media-card__body">
                                    <h3><a href="{{ route('get.media.show', $item->id) }}">{{ $item->title }}</a></h3>
                                    <a class="club-media-card__action" href="{{ route('get.media.show', $item->id) }}">
                                        Xem video <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
