@extends('sell::layouts.master')

@php
    $pageNumber = $items->currentPage();
    $pageTitle = site_t('Video Thép Xanh Nam Định') . ($pageNumber > 1 ? ' – ' . site_t('Trang :number', ['number' => $pageNumber]) : '');
    $pageDescription = site_t('Xem video highlights, các trận đấu và khoảnh khắc đáng nhớ của Câu lạc bộ bóng đá Thép Xanh Nam Định.');
    $pageUrl = $pageNumber > 1 ? route('get.media.index', ['page' => $pageNumber]) : route('get.media.index');
    $pageImage = $items->isNotEmpty() && $items->first()->image
        ? render_url_upload($items->first()->image)
        : asset('images/background_home.jpg');
    $listItems = [];
    foreach ($items as $index => $media) {
        $listItems[] = [
            '@type' => 'ListItem',
            'position' => $items->firstItem() + $index,
            'name' => $media->title,
            'url' => route('get.media.show', $media->id),
        ];
    }
    $mediaSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => site_t('Trang chủ'), 'item' => route('get.sell.index')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Media', 'item' => route('get.media.index')],
                ],
            ],
            [
                '@type' => 'CollectionPage',
                '@id' => $pageUrl . '#webpage',
                'url' => $pageUrl,
                'name' => $pageTitle,
                'description' => $pageDescription,
                'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $listItems],
            ],
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $pageUrl)
@section('robots', $items->isEmpty() ? 'noindex, follow' : 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }} | Thép Xanh Nam Định FC">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} | Thép Xanh Nam Định FC">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <script type="application/ld+json">{!! json_encode($mediaSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/media.css') }}?v={{ filemtime(public_path('css/media.css')) }}">
@endsection

@section('content')
    <div class="club-media">
        <header class="club-media-hero">
            <div class="container">
                <nav class="club-media-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                        <li aria-current="page">Media</li>
                    </ol>
                </nav>
                <span class="club-media-eyebrow">{{ site_t('Thư viện video') }}</span>
                <h1>{{ site_t('Video Thép Xanh Nam Định') }}</h1>
                <p>{{ site_t('Nhìn lại các trận đấu, bàn thắng và khoảnh khắc đáng nhớ của đội bóng Thành Nam.') }}</p>
            </div>
        </header>

        <section class="container club-media-main" aria-labelledby="media-list-title">
            <div class="club-media-heading">
                <div>
                    <h2 id="media-list-title">{{ site_t('Khám phá video') }}</h2>
                    <p>{{ site_t('Chọn một video để xem đầy đủ nội dung.') }}</p>
                </div>
                <span class="club-media-heading__count">{{ $items->total() }} video</span>
            </div>

            @if($items->isNotEmpty())
                <div class="club-media-grid">
                    @foreach($items as $media)
                        @php
                            $publishedAt = $media->created_at ? \Carbon\Carbon::parse($media->created_at, config('app.timezone')) : null;
                        @endphp
                        <article class="club-media-card {{ $loop->first ? 'club-media-card--featured' : '' }}">
                            <a class="club-media-card__image" href="{{ route('get.media.show', $media->id) }}" aria-label="Xem video: {{ $media->title }}">
                                <img src="{{ $media->image ? render_url_upload($media->image) : asset('images/image-default.jpg') }}"
                                     alt="{{ site_t('Ảnh xem trước video :title', ['title' => $media->title]) }}" width="640" height="360"
                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                                <span class="club-media-card__play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                            </a>
                            <div class="club-media-card__body">
                                @if($publishedAt)
                                    <div class="club-media-card__meta">
                                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                        <time datetime="{{ $publishedAt->toDateString() }}">{{ $publishedAt->format('d/m/Y') }}</time>
                                    </div>
                                @endif
                                <h3><a href="{{ route('get.media.show', $media->id) }}">{{ $media->title }}</a></h3>
                                <a class="club-media-card__action" href="{{ route('get.media.show', $media->id) }}">
                                    Xem video <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if($items->hasPages())
                    <nav class="club-media-pagination" aria-label="{{ site_t('Phân trang video') }}">
                        {{ $items->links() }}
                    </nav>
                @endif
            @else
                <div class="club-media-empty">
                    <i class="fa-regular fa-circle-play" aria-hidden="true"></i>
                    <h2>{{ site_t('Video đang được cập nhật') }}</h2>
                    <p>{{ site_t('Hãy quay lại sau để xem những nội dung mới từ câu lạc bộ.') }}</p>
                </div>
            @endif
        </section>
    </div>
@endsection
