@extends('sell::layouts.master')

@php
    $newsUrl = route('get.blog.search');
    $siteName = \Modules\Products\Services\BlogArticlePresentation::SITE_NAME;
    $category = $item->blogCategory;
    $publisher = ['@type' => 'Organization', 'name' => $siteName, 'url' => route('get.sell.index')];
    $dateFormat = app()->getLocale() === 'en' ? 'j M Y' : 'd/m/Y';
    if ($updated && $updated->isSameDay($published)) {
        $dateFormat .= ', H:i';
    }
    $breadcrumbs = [
        ['name' => site_t('Trang chủ'), 'url' => route('get.sell.index')],
        ['name' => site_t('Tin tức'), 'url' => $newsUrl],
    ];
    if ($category) {
        $breadcrumbs[] = [
            'name' => site_t($category->name),
            'url' => route('get.blog.search', ['blog_category_id' => $category->id]),
        ];
    }
    $breadcrumbs[] = ['name' => $item->title, 'url' => $canonicalUrl];
    $articleSchema = array_filter([
        '@type' => 'NewsArticle',
        'headline' => $item->title,
        'description' => $metaDescription,
        'mainEntityOfPage' => $canonicalUrl,
        'url' => $canonicalUrl,
        'image' => $shareImage ? [$shareImage] : null,
        'datePublished' => $published ? $published->toIso8601String() : null,
        'dateModified' => $updated ? $updated->toIso8601String() : null,
        'author' => $authorName !== '' ? ['@type' => 'Person', 'name' => $authorName] : $publisher,
        'publisher' => $publisher,
        'articleSection' => $category->name ?? null,
    ], static fn ($value) => $value !== null);
    $breadcrumbSchema = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(static fn ($crumb, $position) => [
            '@type' => 'ListItem',
            'position' => $position + 1,
            'name' => $crumb['name'],
            'item' => $crumb['url'],
        ], $breadcrumbs, array_keys($breadcrumbs)),
    ];
    $schema = ['@context' => 'https://schema.org', '@graph' => [$articleSchema, $breadcrumbSchema]];
@endphp

@section('title', $item->title)
@section('meta_description', $metaDescription)
@section('canonical', $canonicalUrl)
@section('head')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $item->title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if($shareImage)
        <meta property="og:image" content="{{ $shareImage }}">
        <meta property="og:image:alt" content="{{ $item->title }}">
    @endif
    @if($category)
        <meta property="article:section" content="{{ site_t($category->name) }}">
    @endif
    @foreach($tags as $tag)
        <meta property="article:tag" content="{{ $tag }}">
    @endforeach
    @if($published)
        <meta property="article:published_time" content="{{ $published->toIso8601String() }}">
    @endif
    @if($updated)
        <meta property="article:modified_time" content="{{ $updated->toIso8601String() }}">
    @endif
    <meta name="twitter:card" content="{{ $shareImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $item->title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if($shareImage)
        <meta name="twitter:image" content="{{ $shareImage }}">
        <meta name="twitter:image:alt" content="{{ $item->title }}">
    @endif
    <script type="application/ld+json">@json($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/article-detail.css') }}?v={{ filemtime(public_path('css/article-detail.css')) }}">
@endsection

@section('script')
    <script src="{{ asset('js/article-comments.js') }}?v={{ filemtime(public_path('js/article-comments.js')) }}" defer></script>
@endsection

@section('content')
    <div class="article-page">
        <div class="container">
            <nav class="article-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                <ol>
                    @foreach($breadcrumbs as $crumb)
                        @if($loop->last)
                            <li aria-current="page">{{ $crumb['name'] }}</li>
                        @else
                            <li><a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>

            <div class="article-layout {{ $related->isEmpty() ? 'article-layout--single' : '' }}">
                <div class="article-column">
                    <article class="news-article" aria-labelledby="article-title">
                        <header class="news-article__header">
                            @if($category)
                                <a class="news-article__category" href="{{ route('get.blog.search', ['blog_category_id' => $category->id]) }}">{{ site_t($category->name) }}</a>
                            @endif
                            <h1 id="article-title">{{ $item->title }}</h1>
                            @if($lead !== '')
                                <p class="news-article__lead">{{ $lead }}</p>
                            @endif
                            <div class="news-article__byline">
                                <div class="news-article__author">
                                    <img src="{{ $authorAvatar }}" alt="" width="40" height="40" decoding="async"
                                         onerror="this.onerror=null;this.src='{{ asset('images/avatar-default-small.webp') }}';">
                                    <div>
                                        <strong>{{ $authorName ?: $siteName }}</strong>
                                        <div class="news-article__meta">
                                            @if($published)
                                                <time datetime="{{ $published->toIso8601String() }}">{{ $published->translatedFormat($dateFormat) }}</time>
                                            @endif
                                            @if($updated)
                                                <span>{{ site_t('Cập nhật ngày') }} <time datetime="{{ $updated->toIso8601String() }}">{{ $updated->translatedFormat($dateFormat) }}</time></span>
                                            @endif
                                            @if($minutes !== null)
                                                <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ site_t(':minutes phút đọc', ['minutes' => $minutes]) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <a class="news-article__comment-link" href="#comments">
                                    <i class="fa-regular fa-comment" aria-hidden="true"></i>{{ site_t('Bình luận') }} <span data-article-comment-count>{{ $commentCount }}</span>
                                </a>
                            </div>
                        </header>

                        @if($coverUrl)
                            <div class="news-article__cover">
                                <img src="{{ $coverUrl }}" alt="{{ $item->title }}" width="960" height="540"
                                     fetchpriority="high" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                            </div>
                        @endif
                        <div class="news-article__body">
                            <div class="article-prose">{!! $body !!}</div>
                            @if($tags->isNotEmpty())
                                <ul class="news-article__tags" aria-label="{{ site_t('Chủ đề bài viết') }}">
                                    @foreach($tags as $tag)
                                        <li><a href="{{ route('get.blog.search', ['tag' => mb_strtolower($tag)]) }}">{{ $tag }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </article>
                </div>

                @if($related->isNotEmpty())
                    <aside class="article-related" aria-labelledby="related-articles-title">
                        <h2 id="related-articles-title">{{ site_t('Bài viết liên quan') }}</h2>
                        <ul>
                            @foreach($related as $relatedArticle)
                                <li>@include('products::pages.blogs.includes.inc_item_blog_detail')</li>
                            @endforeach
                        </ul>
                        <a class="article-related__more" href="{{ $newsUrl }}">
                            {{ site_t('Xem tất cả tin') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </aside>
                @endif
            </div>

            @include('base::layouts.includes.inc_comment')
        </div>
    </div>
@endsection
