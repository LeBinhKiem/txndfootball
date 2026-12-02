@extends('sell::layouts.master')

@php
    $storeTitle = site_t('Cửa hàng sản phẩm');
    $storeDescription = site_t('Khám phá sản phẩm tại cửa hàng Thép Xanh Nam Định FC. Xem hình ảnh, giá bán và thông tin chi tiết trước khi đặt hàng.');
    $storeUrl = route('get.sell.search');
    $canonicalUrl = !$hasFilters && $items->currentPage() > 1
        ? route('get.sell.search', ['page' => $items->currentPage()])
        : $storeUrl;
    $selectedCategory = $categories->firstWhere('id', $filters['category_id']);
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => site_t('Trang chủ'), 'item' => route('get.sell.index')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => site_t('Cửa hàng'), 'item' => $storeUrl],
        ],
    ];
@endphp

@section('title', $storeTitle)
@section('meta_description', $storeDescription)
@section('canonical', $canonicalUrl)
@section('robots', $hasFilters || $items->isEmpty() ? 'noindex, follow' : 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $storeTitle }} | Thép Xanh Nam Định FC">
    <meta property="og:description" content="{{ $storeDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ asset('images/image2.jpg') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="{{ asset('images/image2.jpg') }}">
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@stop

@section('css')
    <style>
        .store-page { background: var(--site-night-soft, #f4f7fb); color: var(--site-night-ink, #1d344d); }
        .store-hero { background-color: #0b2748; background-image: linear-gradient(90deg, rgba(7,28,54,.96) 0%, rgba(8,35,66,.88) 46%, rgba(8,35,66,.38) 100%), url('{{ asset('images/image2.jpg') }}'); background-position: center, center 28%; background-size: cover; color: #fff; overflow: hidden; padding: 30px 0 75px; position: relative; }
        .store-hero .container { position: relative; z-index: 1; }
        .store-breadcrumb { font-size: 14px; margin-bottom: 32px; }
        .store-breadcrumb ol { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; margin: 0; padding: 0; }
        .store-breadcrumb li + li::before { color: rgba(255,255,255,.65); content: '/'; margin-right: 8px; }
        .store-breadcrumb a, .store-breadcrumb [aria-current] { color: #fff; text-decoration: none; }
        .store-breadcrumb a:hover { text-decoration: underline; }
        .store-breadcrumb [aria-current] { font-weight: 700; }
        .store-hero__eyebrow { color: #d7eaff; font-size: 14px; font-weight: 800; letter-spacing: .08em; margin: 0 0 10px; text-transform: uppercase; }
        .store-hero h1 { color: #fff; font-size: clamp(30px, 4vw, 48px); font-weight: 800; letter-spacing: -.035em; line-height: 1.15; margin: 0 0 12px; }
        .store-hero__description { color: #e5f1fc; font-size: 17px; line-height: 1.6; margin: 0; max-width: 650px; }
        .store-content { padding: 0 0 72px; }
        .store-filters { align-items: end; background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dce6ef); border-radius: 16px; box-shadow: 0 12px 34px rgba(28,64,103,.09); display: grid; gap: 16px; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr) minmax(0, .9fr) auto; margin: -38px 0 38px; padding: 22px; position: relative; z-index: 2; }
        .store-filter label { color: var(--site-night-link, #314a63); display: block; font-size: 14px; font-weight: 700; margin: 0 0 8px; }
        .store-filter .form-control, .store-filter .form-select { background-color: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #cbd9e6); border-radius: 9px; color: var(--site-night-ink, #1d344d); font-size: 16px; height: 48px; padding: 10px 14px; width: 100%; }
        .store-filter .form-control:focus, .store-filter .form-select:focus { border-color: #3271b5; box-shadow: 0 0 0 3px rgba(50,113,181,.16); }
        .store-filter .form-control::placeholder { color: var(--site-night-link, #8496a7); }
        .store-filter .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath d='m4 6 4 4 4-4' fill='none' stroke='%23576f86' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.7'/%3E%3C/svg%3E"); background-position: right 13px center; background-repeat: no-repeat; padding-right: 38px; }
        .store-filter-actions { display: flex; gap: 9px; }
        .store-filter-actions button, .store-filter-actions a { align-items: center; border-radius: 9px; display: inline-flex; font-size: 15px; font-weight: 700; height: 48px; justify-content: center; padding: 0 18px; text-decoration: none; white-space: nowrap; }
        .store-filter-actions button { background: #3271b5; border: 1px solid #3271b5; color: #fff; }
        .store-filter-actions button:hover { background: #245b94; }
        .store-filter-actions a { border: 1px solid var(--site-night-border, #cbd9e6); color: var(--site-night-link, #35536f); }
        .store-filter-actions a:hover { background: var(--site-night-soft, #edf5fc); }
        .store-results__header { align-items: end; display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; }
        .store-results__eyebrow { color: var(--site-night-link, #3271b5); font-size: 14px; font-weight: 800; letter-spacing: .06em; margin: 0 0 5px; text-transform: uppercase; }
        .store-results h2 { font-size: clamp(23px, 2.5vw, 30px); font-weight: 800; letter-spacing: -.02em; margin: 0; }
        .store-results__count { color: var(--site-night-link, #60778d); font-size: 15px; margin: 0; white-space: nowrap; }
        .store-grid { display: grid; gap: 22px; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .store-card { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #e0e8f0); border-radius: 16px; box-shadow: 0 9px 26px rgba(28,64,103,.05); display: flex; flex-direction: column; min-width: 0; overflow: hidden; transition: box-shadow .18s, transform .18s; }
        .store-card:hover { box-shadow: 0 16px 34px rgba(28,64,103,.13); transform: translateY(-3px); }
        .store-card__media { align-items: center; background: var(--site-night-surface, #f7f9fc); display: flex; justify-content: center; overflow: hidden; position: relative; text-decoration: none; }
        .store-card__media img { aspect-ratio: 4 / 3; display: block; height: auto; object-fit: contain; padding: 16px; width: 100%; }
        .store-card__badge { background: #c42d4b; border-radius: 7px; color: #fff; font-size: 13px; font-weight: 800; left: 14px; padding: 6px 9px; position: absolute; top: 14px; }
        .store-card__badge--muted { background: #526a80; }
        .store-card__body { display: flex; flex: 1; flex-direction: column; padding: 20px; }
        .store-card__category { color: var(--site-night-link, #3271b5); font-size: 14px; font-weight: 700; margin: 0 0 8px; }
        .store-card h3 { font-size: 19px; font-weight: 750; line-height: 1.4; margin: 0 0 16px; }
        .store-card h3 a { color: var(--site-night-ink, #1d344d); text-decoration: none; }
        .store-card h3 a:hover { color: var(--site-night-link, #245b94); text-decoration: underline; }
        .store-card__price { color: var(--site-night-ink, #1d344d); font-size: 20px; font-weight: 800; margin: auto 0 0; }
        .store-card__old-price { color: var(--site-night-link, #72869a); font-size: 14px; font-weight: 500; margin-left: 8px; text-decoration: line-through; white-space: nowrap; }
        .store-card__link { border-top: 1px solid var(--site-night-border, #e8eef4); color: var(--site-night-link, #245b94); display: block; font-size: 15px; font-weight: 700; margin-top: 16px; padding-top: 14px; text-decoration: none; }
        .store-card__link:hover { text-decoration: underline; }
        .store-empty { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 16px; padding: 52px 24px; text-align: center; }
        .store-empty i { color: #9db3c7; font-size: 38px; margin-bottom: 16px; }
        .store-empty h3 { font-size: 22px; font-weight: 800; margin: 0 0 8px; }
        .store-empty p { color: var(--site-night-link, #61778c); margin: 0 0 18px; }
        .store-empty a { color: var(--site-night-link, #245b94); font-weight: 700; }
        .store-pagination { display: flex; justify-content: center; margin-top: 32px; }
        @media (max-width: 1100px) { .store-filters { grid-template-columns: repeat(3, minmax(0, 1fr)); } .store-filter-actions { grid-column: 1 / -1; } }
        @media (max-width: 767px) { .store-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .store-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); } .store-filter:first-child { grid-column: 1 / -1; } }
        @media (max-width: 575px) { .store-hero { padding: 24px 0 68px; } .store-breadcrumb { margin-bottom: 26px; } .store-content { padding-bottom: 48px; } .store-filters { border-radius: 14px; grid-template-columns: 1fr; margin-top: -32px; padding: 18px; } .store-filter:first-child, .store-filter-actions { grid-column: auto; } .store-filter-actions > * { flex: 1; } .store-results__header { align-items: flex-start; flex-direction: column; gap: 5px; } .store-grid { grid-template-columns: 1fr; } }
    </style>
@stop

@section('content')
    <div class="store-page">
        <section class="store-hero" aria-labelledby="store-title">
            <div class="container">
                <nav class="store-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                        <li aria-current="page">{{ site_t('Cửa hàng') }}</li>
                    </ol>
                </nav>
                <p class="store-hero__eyebrow">Thép Xanh Nam Định FC</p>
                <h1 id="store-title">{{ site_t('Cửa hàng sản phẩm') }}</h1>
                <p class="store-hero__description">{{ site_t('Khám phá và lựa chọn sản phẩm tại cửa hàng Thép Xanh Nam Định FC.') }}</p>
            </div>
        </section>

        <section class="store-content store-results" aria-labelledby="store-results-title">
            <div class="container">
                <form class="store-filters" action="{{ $storeUrl }}" method="get" role="search" aria-label="{{ site_t('Tìm và lọc sản phẩm') }}">
                    <div class="store-filter">
                        <label for="store-name">{{ site_t('Tên sản phẩm') }}</label>
                        <input id="store-name" class="form-control" type="search" name="name" value="{{ $filters['name'] }}" placeholder="{{ site_t('Bạn đang tìm sản phẩm gì?') }}" autocomplete="off">
                    </div>
                    <div class="store-filter">
                        <label for="store-category">{{ site_t('Danh mục') }}</label>
                        <select id="store-category" class="form-select" name="category_id">
                            <option value="">{{ site_t('Tất cả danh mục') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) $filters['category_id'] === (string) $category->id ? 'selected' : '' }}>{{ site_t($category->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="store-filter">
                        <label for="store-sort">{{ site_t('Sắp xếp') }}</label>
                        <select id="store-sort" class="form-select" name="sort">
                            <option value="newest" {{ $filters['sort'] === 'newest' ? 'selected' : '' }}>{{ site_t('Mới nhất') }}</option>
                            <option value="oldest" {{ $filters['sort'] === 'oldest' ? 'selected' : '' }}>{{ site_t('Cũ nhất') }}</option>
                            <option value="price_asc" {{ $filters['sort'] === 'price_asc' ? 'selected' : '' }}>{{ site_t('Giá tăng dần') }}</option>
                            <option value="price_desc" {{ $filters['sort'] === 'price_desc' ? 'selected' : '' }}>{{ site_t('Giá giảm dần') }}</option>
                        </select>
                    </div>
                    <div class="store-filter-actions">
                        <button type="submit">{{ site_t('Áp dụng') }}</button>
                        <a href="{{ $storeUrl }}">{{ site_t('Xóa lọc') }}</a>
                    </div>
                </form>

                <header class="store-results__header">
                    <div>
                        <p class="store-results__eyebrow">{{ site_t('Danh sách sản phẩm') }}</p>
                        <h2 id="store-results-title">{{ $selectedCategory ? $selectedCategory->name : site_t('Tất cả sản phẩm') }}</h2>
                    </div>
                    <p class="store-results__count">{{ number_format($items->total()) }} {{ site_t('sản phẩm') }}</p>
                </header>

                @if($items->count() > 0)
                    <div class="store-grid">
                        @foreach($items as $item)
                            @php($salePrice = (int) round($item->price * (100 - $item->percent_sale) / 100))
                            <article class="store-card">
                                <a class="store-card__media" href="{{ route('get.sell.detail', $item->id) }}" aria-label="Xem {{ $item->name }}">
                                    @if($item->amount <= 0)
                                        <span class="store-card__badge store-card__badge--muted">{{ site_t('Tạm hết hàng') }}</span>
                                    @elseif($item->percent_sale > 0)
                                        <span class="store-card__badge">{{ site_t('Giảm') }} {{ $item->percent_sale }}%</span>
                                    @endif
                                    <img src="{{ render_url_upload($item->image) }}" alt="{{ $item->name }}" width="640" height="480" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                                </a>
                                <div class="store-card__body">
                                    <p class="store-card__category">{{ site_t($item->category->name ?? 'Sản phẩm') }}</p>
                                    <h3><a href="{{ route('get.sell.detail', $item->id) }}">{{ $item->name }}</a></h3>
                                    <p class="store-card__price">{{ number_format($salePrice) }} {{ site_t('VNĐ') }}
                                        @if($item->percent_sale > 0)
                                            <span class="store-card__old-price">{{ number_format($item->price) }} {{ site_t('VNĐ') }}</span>
                                        @endif
                                    </p>
                                    <a class="store-card__link" href="{{ route('get.sell.detail', $item->id) }}">{{ site_t('Xem chi tiết') }} {{ $item->name }}</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    @if($items->hasPages())
                        <div class="store-pagination">{{ $items->appends($filterQuery)->links() }}</div>
                    @endif
                @else
                    <div class="store-empty">
                        <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                        <h3>{{ site_t('Không tìm thấy sản phẩm') }}</h3>
                        <p>{{ site_t('Thử tên sản phẩm hoặc danh mục khác để xem thêm lựa chọn.') }}</p>
                        <a href="{{ $storeUrl }}">{{ site_t('Xem tất cả sản phẩm') }}</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@stop
