@extends('sell::layouts.master')

@php
    $pageTitle = site_t('Tin tức Thép Xanh Nam Định');
    $pageDescription = site_t('Tin tức chính thức, thông tin đội bóng, lịch thi đấu, chuyển nhượng và những câu chuyện mới nhất từ Câu lạc bộ Thép Xanh Nam Định.');
    $currentCategoryId = (string) form_query('blog_category_id', $query);
    $featured = $items->first();
    $remainingItems = $items->getCollection()->slice(1);
    $schemaItems = $items->getCollection()->values()->map(static function ($article, $index) {
        return [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('get.blog.detail', $article->slug),
            'name' => $article->title,
        ];
    })->all();
    $newsSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $pageTitle,
        'description' => $pageDescription,
        'url' => route('get.blog.search'),
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => 'Thép Xanh Nam Định FC',
            'url' => route('get.sell.index'),
        ],
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => $items->count(),
            'itemListElement' => $schemaItems,
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', route('get.blog.search'))
@section('robots', count($query) ? 'noindex, follow, max-image-preview:large' : 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ route('get.blog.search') }}">
    <meta property="og:image" content="{{ asset('images/background_home.jpg') }}">
    <meta property="og:image:alt" content="{{ site_t('Câu lạc bộ bóng đá Thép Xanh Nam Định tại sân Thiên Trường') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ asset('images/background_home.jpg') }}">
    <script type="application/ld+json">{!! json_encode($newsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
    <div class="news-page">
        <header class="news-hero"
                style="--news-hero-image: url('{{ asset('images/background_home.webp') }}')">
            <div class="container news-hero__inner">
                <nav class="news-breadcrumb" aria-label="{{ site_t('Đường dẫn') }}">
                    <a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">{{ site_t('Tin tức') }}</span>
                </nav>

                <div class="news-hero__content">
                    <span class="news-hero__eyebrow">
                        <i class="fa-regular fa-futbol" aria-hidden="true"></i>
                        {{ site_t('Trung tâm tin tức chính thức') }}
                    </span>
                    <h1>{{ site_t('Tin tức Thép Xanh Nam Định') }}</h1>
                    <p>{{ site_t('Cập nhật nhanh nhất mọi diễn biến, câu chuyện và khoảnh khắc đáng nhớ của đội bóng Thành Nam.') }}</p>
                    <div class="news-hero__meta" aria-label="{{ site_t('Thông tin trang tin tức') }}">
                        <span><strong>{{ number_format($items->total()) }}</strong> {{ site_t('bài viết') }}</span>
                        <span><i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ site_t('Chính thống') }}</span>
                        <span><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> {{ site_t('Cập nhật liên tục') }}</span>
                    </div>
                </div>
            </div>
        </header>

        <nav class="news-category-bar" aria-label="{{ site_t('Chuyên mục tin tức') }}">
            <div class="container news-category-bar__inner">
                <a href="{{ route('get.blog.search') }}"
                   class="news-category-pill {{ $currentCategoryId === '' ? 'is-active' : '' }}"
                   @if($currentCategoryId === '') aria-current="page" @endif>
                    {{ site_t('Tất cả tin') }}
                </a>
                @foreach($blogCategories as $category)
                    <a href="{{ route('get.blog.search', ['blog_category_id' => $category['id']]) }}"
                       class="news-category-pill {{ $currentCategoryId === (string) $category['id'] ? 'is-active' : '' }}"
                       @if($currentCategoryId === (string) $category['id']) aria-current="page" @endif>
                        {{ $category['name'] }}
                    </a>
                    @if(!empty($category['child']))
                        @foreach($category['child'] as $child)
                            <a href="{{ route('get.blog.search', ['blog_category_id' => $child['id']]) }}"
                               class="news-category-pill {{ $currentCategoryId === (string) $child['id'] ? 'is-active' : '' }}"
                               @if($currentCategoryId === (string) $child['id']) aria-current="page" @endif>
                                {{ $child['name'] }}
                            </a>
                        @endforeach
                    @endif
                @endforeach
            </div>
        </nav>

        <div class="container news-layout">
            <main class="news-content" aria-label="{{ site_t('Danh sách tin tức') }}">
                @if($featured)
                    @php
                        $featuredCategory = optional($featured->blogCategory)->name ?: site_t('Tin tức');
                        $featuredAuthor = optional($featured->admin)->name ?: site_t('Ban biên tập');
                        $featuredDescription = \Illuminate\Support\Str::limit(
                            trim(strip_tags($featured->short_description)),
                            220
                        );
                    @endphp
                    <section class="news-featured" aria-labelledby="featured-news-title">
                        <div class="news-section-heading">
                            <div>
                                <span class="news-section-heading__eyebrow">{{ site_t('Tiêu điểm') }}</span>
                                <h2 id="featured-news-title">{{ site_t('Câu chuyện nổi bật') }}</h2>
                            </div>
                            <span class="news-section-heading__line" aria-hidden="true"></span>
                        </div>

                        <article class="news-featured-card" itemscope itemtype="https://schema.org/NewsArticle">
                            <a class="news-featured-card__media"
                               href="{{ route('get.blog.detail', $featured->slug) }}"
                               aria-label="{{ site_t('Đọc bài: :title', ['title' => $featured->title]) }}">
                                <img src="{{ render_url_upload($featured->logo) }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';"
                                     alt="{{ $featured->title }}" fetchpriority="high" decoding="async"
                                     itemprop="image">
                                <span class="news-featured-card__badge">{{ $featuredCategory }}</span>
                            </a>

                            <div class="news-featured-card__body">
                                <div class="news-article-meta">
                                    <time datetime="{{ date('c', strtotime($featured->created_at)) }}"
                                          itemprop="datePublished">
                                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                        {{ date('d/m/Y', strtotime($featured->created_at)) }}
                                    </time>
                                    <span>
                                        <i class="fa-regular fa-clock" aria-hidden="true"></i>
                                        {{ calculate_time_for_read($featured->content) }}
                                    </span>
                                </div>

                                <h2 itemprop="headline">
                                    <a href="{{ route('get.blog.detail', $featured->slug) }}">
                                        {{ $featured->title }}
                                    </a>
                                </h2>
                                <p itemprop="description">{{ $featuredDescription }}</p>

                                <div class="news-featured-card__footer">
                                    <div class="news-author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                        <img src="{{ render_url_upload(optional($featured->admin)->logo) }}"
                                             onerror="this.onerror=null;this.src='{{ asset('images/avatar-default.png') }}';"
                                             alt="" loading="lazy" decoding="async">
                                        <span>
                                            <small>{{ site_t('Thực hiện bởi') }}</small>
                                            <strong itemprop="name">{{ $featuredAuthor }}</strong>
                                        </span>
                                    </div>
                                    <a class="news-read-more" href="{{ route('get.blog.detail', $featured->slug) }}">
                                        {{ site_t('Đọc bài viết') }}
                                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </section>

                    @if($remainingItems->count())
                        <section class="news-latest" aria-labelledby="latest-news-title">
                            <div class="news-section-heading">
                                <div>
                                    <span class="news-section-heading__eyebrow">{{ site_t('Mới cập nhật') }}</span>
                                    <h2 id="latest-news-title">{{ site_t('Tin tức mới nhất') }}</h2>
                                </div>
                                <span class="news-section-heading__line" aria-hidden="true"></span>
                            </div>

                            <div class="news-grid">
                                @foreach($remainingItems as $item)
                                    @include('products::pages.blogs.includes.inc_item_blog', ['item' => $item])
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if($items->hasPages())
                        <nav class="news-pagination" aria-label="{{ site_t('Phân trang tin tức') }}">
                            {!! \Modules\Base\Helpers\Classics\PaginateHelper::paginate($items, $query) !!}
                        </nav>
                    @endif
                @else
                    <section class="news-empty">
                        <span><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
                        <h2>{{ site_t('Chưa có bài viết phù hợp') }}</h2>
                        <p>{{ site_t('Chuyên mục này đang được cập nhật. Mời bạn quay lại sau để theo dõi những tin tức mới nhất.') }}</p>
                        <a href="{{ route('get.blog.search') }}">{{ site_t('Xem tất cả tin tức') }}</a>
                    </section>
                @endif
            </main>

        </div>
    </div>
@endsection
