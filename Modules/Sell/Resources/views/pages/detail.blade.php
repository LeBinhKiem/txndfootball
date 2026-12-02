@extends('sell::layouts.master')

@php
    $canonicalUrl = route('get.sell.detail', $item->id);
    $categoryName = $item->category ? site_t($item->category->name) : null;
    $breadcrumbs = [
        ['name' => site_t('Trang chủ'), 'url' => route('get.sell.index')],
        ['name' => site_t('Cửa hàng'), 'url' => route('get.sell.search')],
    ];
    if ($categoryName) {
        $breadcrumbs[] = [
            'name' => $categoryName,
            'url' => route('get.sell.search', ['category_id' => $item->category_id]),
        ];
    }
    $breadcrumbs[] = ['name' => $item->name, 'url' => $canonicalUrl];

    $description = trim((string) $item->description);
    $metaText = trim(preg_replace('/\s+/u', ' ', strip_tags($description)) ?? '');
    $metaDescription = \Illuminate\Support\Str::limit($metaText ?: site_t('Xem giá và tình trạng hàng của :product tại cửa hàng Thép Xanh Nam Định FC.', ['product' => $item->name]), 155);
    $placeholderImage = asset('images/image-default.jpg');
    $photo = trim((string) render_url_upload((string) $item->image));
    $imageUrl = $photo !== '' ? url($photo) : $placeholderImage;

    $price = (int) round($item->price * (100 - $item->percent_sale) / 100);
    $stock = max(0, (int) $item->amount);
    $canBuy = $stock > 0 && $price > 0;
    $discounted = $price > 0 && $price < $item->price;
    $separator = app()->getLocale() === 'en' ? ',' : '.';
    $money = fn ($amount) => number_format($amount, 0, '', $separator) . ' ' . site_t('VNĐ');
    $formattedRating = $vote['total'] ? number_format($vote['average'], 1, $separator === '.' ? ',' : '.', '') : null;
    $ratingLabel = $vote['total'] === 1 ? site_t('1 đánh giá') : site_t(':count đánh giá', ['count' => $vote['total']]);

    $productSchema = [
        '@type' => 'Product',
        'name' => $item->name,
        'url' => $canonicalUrl,
    ];
    if ($metaText !== '') {
        $productSchema['description'] = $metaText;
    }
    if ($photo !== '') {
        $productSchema['image'] = [$imageUrl];
    }
    if ($price > 0) {
        $productSchema['offers'] = [
            '@type' => 'Offer',
            'url' => $canonicalUrl,
            'priceCurrency' => 'VND',
            'price' => $price,
            'availability' => $canBuy ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ];
    }
    if ($vote['total']) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $vote['average'],
            'ratingCount' => $vote['total'],
        ];
    }
    $breadcrumbSchema = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(static fn ($crumb, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb['name'],
            'item' => $crumb['url'],
        ], $breadcrumbs, array_keys($breadcrumbs)),
    ];
    $schema = ['@context' => 'https://schema.org', '@graph' => [$productSchema, $breadcrumbSchema]];
@endphp

@section('title', $item->name)
@section('meta_description', $metaDescription)
@section('canonical', $canonicalUrl)

@section('head')
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $item->name }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:image:alt" content="{{ $item->name }}">
    @if($price > 0)
        <meta property="product:price:amount" content="{{ $price }}">
        <meta property="product:price:currency" content="VND">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">@json($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}?v={{ filemtime(public_path('css/product-detail.css')) }}">
@endsection

@section('content')
    <article class="product-detail" aria-labelledby="product-title">
        <div class="container">
            <nav class="product-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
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

            <div class="product-detail__hero">
                <div class="product-detail__media">
                    <img src="{{ $imageUrl }}" alt="{{ $item->name }}" width="720" height="600"
                         fetchpriority="high" decoding="async"
                         onerror="this.onerror=null;this.src='{{ $placeholderImage }}';">
                </div>

                <div class="product-detail__info">
                    <header class="product-detail__heading">
                        <h1 id="product-title">{{ $item->name }}</h1>
                        <a class="product-rating-link" href="#reviews">
                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                            @if($formattedRating)
                                <strong>{{ $formattedRating }}/5</strong>
                                <span>{{ $ratingLabel }}</span>
                            @else
                                {{ site_t('Chưa có đánh giá') }}
                            @endif
                        </a>
                    </header>

                    <div class="product-detail__offer">
                        @if($price > 0)
                            <div class="product-prices">
                                <span class="product-price">{{ $money($price) }}</span>
                                @if($discounted)
                                    <del>{{ $money($item->price) }}</del>
                                    <span class="product-discount">{{ site_t('Giảm') }} {{ $item->percent_sale }}%</span>
                                @endif
                            </div>
                        @endif
                        <p class="product-stock {{ $canBuy ? 'product-stock--available' : '' }}">
                            <i class="fa-solid {{ $canBuy ? 'fa-circle-check' : 'fa-circle-info' }}" aria-hidden="true"></i>
                            {{ $canBuy ? site_t('Còn :count trong kho', ['count' => $stock]) : site_t($stock === 0 ? 'Tạm hết hàng' : 'Sản phẩm hiện không khả dụng') }}
                        </p>
                    </div>

                    @if($canBuy)
                        <form class="product-buy" action="{{ route('post.sell.insertCart') }}" method="post" data-product-buy>
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                            <label for="product-quantity">{{ site_t('Số lượng') }}</label>
                            <div class="product-buy__controls">
                                <div class="product-quantity">
                                    <button type="button" data-product-step="-1" aria-label="{{ site_t('Giảm số lượng') }}" disabled>
                                        <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                    </button>
                                    <input type="number" name="amount" id="product-quantity" inputmode="numeric"
                                           value="1" min="1" max="{{ $stock }}" step="1" required>
                                    <button type="button" data-product-step="1" aria-label="{{ site_t('Tăng số lượng') }}" @if($stock === 1) disabled @endif>
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <button class="product-action" type="submit">
                                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                                    {{ site_t('Thêm vào giỏ hàng') }}
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="product-payment">
                        <p>{{ site_t('Các phương thức thanh toán') }}</p>
                        <ul>
                            <li><i class="fa-solid fa-money-bill" aria-hidden="true"></i> {{ site_t('Thanh toán khi nhận hàng') }}</li>
                            <li><i class="fa-solid fa-qrcode" aria-hidden="true"></i> {{ site_t('Quét mã QR MoMo') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <nav class="product-detail__jump" aria-label="{{ site_t('Thông tin sản phẩm') }}">
                <a href="#description">{{ site_t('Mô tả') }}</a>
                <a href="#reviews">{{ site_t('Đánh giá') }} <span>{{ $vote['total'] }}</span></a>
            </nav>
            <section id="description" class="product-section" aria-labelledby="description-title">
                <h2 id="description-title">{{ site_t('Mô tả sản phẩm') }}</h2>
                <p class="product-description">{{ $description !== '' ? $description : site_t('Chưa có thông tin sản phẩm.') }}</p>
            </section>

            <section id="reviews" class="product-section" aria-labelledby="reviews-title">
                <h2 id="reviews-title">{{ site_t('Đánh giá sản phẩm') }}</h2>
                @include('base::layouts.includes.inc_vote')
            </section>

            @if($productsOther->isNotEmpty())
                <section class="product-related" aria-labelledby="related-title">
                    <h2 id="related-title">{{ site_t('Sản phẩm tương tự') }}</h2>
                    <div class="row">
                        @foreach($productsOther as $product)
                            @include('sell::items.item_product', ['item' => $product])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
@endsection

@section('script')
    @if($canBuy)
        <script src="{{ asset('js/product-detail.js') }}?v={{ filemtime(public_path('js/product-detail.js')) }}" defer></script>
    @endif
@endsection
