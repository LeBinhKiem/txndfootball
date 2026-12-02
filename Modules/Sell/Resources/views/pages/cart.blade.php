@extends('sell::layouts.master')

@section('title', site_t('Giỏ hàng'))
@section('meta_description', site_t('Xem sản phẩm đã chọn, cập nhật số lượng và kiểm tra tổng tiền tại cửa hàng Thép Xanh Nam Định FC.'))
@section('robots', 'noindex, nofollow')
@section('canonical', route('get.sell.cart'))

@section('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}?v={{ filemtime(public_path('css/cart.css')) }}">
@endsection

@section('content')
    @php
        $currency = site_t('VNĐ');
        $locale = app()->getLocale() === 'en' ? 'en-GB' : 'vi-VN';
        $formatMoney = fn ($amount) => number_format($amount, 0, '', $locale === 'en-GB' ? ',' : '.') . ' ' . $currency;
        $storeUrl = route('get.sell.search');
        $checkoutUrl = route('get.sell.checkout');
    @endphp

    <div class="cart-page" data-cart data-update-url="{{ route('post.sell.updateCart') }}"
         data-locale="{{ $locale }}" data-currency="{{ $currency }}"
         data-confirm-message="{{ site_t('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?') }}"
         data-confirm-action="{{ site_t('Xóa khỏi giỏ hàng') }}"
         data-save-error="{{ site_t('Không thể cập nhật giỏ hàng. Vui lòng thử lại.') }}"
         data-quantity-error="{{ site_t('Vui lòng nhập số lượng từ 1 đến số hàng còn lại.') }}">
        @csrf
        <div class="container">
            <nav class="cart-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                <ol>
                    <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                    <li><a href="{{ $storeUrl }}">{{ site_t('Cửa hàng') }}</a></li>
                    <li aria-current="page">{{ site_t('Giỏ hàng') }}</li>
                </ol>
            </nav>

            <header class="cart-heading">
                <h1>{{ site_t('Giỏ hàng') }}</h1>
                <a class="cart-back" href="{{ $storeUrl }}" data-cart-continue @if($items->isEmpty()) hidden @endif>
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    {{ site_t('Tiếp tục mua sắm') }}
                </a>
            </header>

            <div class="cart-alert site-inline-notice" data-notice-type="error" role="alert" data-nosnippet hidden>
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                <span data-cart-alert></span>
            </div>

            <div class="cart-layout" data-cart-content @if($items->isEmpty()) hidden @endif>
                <section class="cart-card cart-products" aria-labelledby="cart-products-title">
                    <header class="cart-products__header">
                        <h2 id="cart-products-title">{{ site_t('Sản phẩm') }}</h2>
                        <span>{{ site_t('Số lượng') }}</span>
                        <span>{{ site_t('Thành tiền') }}</span>
                    </header>

                    <ul class="cart-products__list" role="list" data-cart-items>
                        @foreach($items as $item)
                            @php
                                $product = $item['product'];
                                $productName = $product->name ?? site_t('Sản phẩm hiện không khả dụng');
                                $available = $item['stock'] > 0;
                                $canViewProduct = $product && (int) $product->status === \Modules\Products\Enums\ProductEnum::STATUS_ACTIVE;
                            @endphp
                            <li class="cart-item" data-cart-item data-product-id="{{ $item['id'] }}"
                                data-quantity="{{ $item['quantity'] }}" data-stock="{{ $item['stock'] }}"
                                data-unit-price="{{ $item['unit_price'] }}" data-subtotal="{{ $item['subtotal'] }}">
                                <div class="cart-item__product">
                                    <div class="cart-item__image">
                                        <img src="{{ $product ? render_url_upload($product->image) : asset('images/image-default.jpg') }}"
                                             alt="" width="88" height="88" @unless($loop->first) loading="lazy" @endunless decoding="async"
                                             onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                                    </div>
                                    <div>
                                        <h3 class="cart-item__name">
                                            @if($canViewProduct)
                                                <a href="{{ route('get.sell.detail', $item['id']) }}">{{ $productName }}</a>
                                            @else
                                                {{ $productName }}
                                            @endif
                                        </h3>
                                        @if($available)
                                            <p class="cart-item__unit">{{ site_t('Đơn giá') }} <strong>{{ $formatMoney($item['unit_price']) }}</strong></p>
                                            <p class="cart-item__stock">{{ site_t('Còn :count trong kho', ['count' => $item['stock']]) }}</p>
                                            <p class="cart-item__warning" data-cart-item-warning @if($item['valid']) hidden @endif>
                                                {{ site_t('Cập nhật số lượng để tiếp tục.') }}
                                            </p>
                                        @elseif($product)
                                            <p class="cart-item__warning">{{ site_t('Sản phẩm hiện không khả dụng') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="cart-item__actions">
                                    @if($available)
                                        <div class="cart-quantity" role="group" aria-label="{{ site_t('Số lượng') }} · {{ $productName }}">
                                            <button type="button" data-cart-step="-1" aria-label="{{ site_t('Giảm số lượng') }}"
                                                    @if($item['quantity'] <= 1) disabled @endif>
                                                <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                            </button>
                                            <input type="number" min="1" max="{{ $item['stock'] }}" step="1" inputmode="numeric"
                                                   value="{{ $item['quantity'] }}" data-cart-quantity
                                                   aria-label="{{ site_t('Số lượng') }} · {{ $productName }}"
                                                   @unless($item['valid']) aria-invalid="true" @endunless>
                                            <button type="button" data-cart-step="1" aria-label="{{ site_t('Tăng số lượng') }}"
                                                    @if($item['quantity'] >= $item['stock']) disabled @endif>
                                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    @endif
                                    <button class="cart-remove" type="button" data-cart-remove
                                            aria-label="{{ site_t('Xóa') }} · {{ $productName }}">
                                        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                        {{ site_t('Xóa') }}
                                    </button>
                                </div>

                                <div class="cart-item__subtotal">
                                    <span class="cart-item__subtotal-label">{{ site_t('Thành tiền') }}</span>
                                    <strong data-cart-line-total>{{ $available ? $formatMoney($item['subtotal']) : '—' }}</strong>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <aside class="cart-card cart-summary" aria-labelledby="cart-summary-title">
                    <h2 id="cart-summary-title">{{ site_t('Tóm tắt đơn hàng') }}</h2>
                    <dl class="cart-summary__details">
                        <div>
                            <dt>{{ site_t('Mặt hàng') }}</dt>
                            <dd data-cart-count>{{ $items->count() }}</dd>
                        </div>
                        <div class="cart-summary__total">
                            <dt>{{ site_t('Tạm tính') }}</dt>
                            <dd data-cart-total aria-live="polite">{{ $formatMoney($total) }}</dd>
                        </div>
                    </dl>
                    <p class="cart-summary__warning site-inline-notice" data-notice-type="warning" data-cart-review data-nosnippet @unless($needsReview) hidden @endunless>
                        {{ site_t('Cập nhật số lượng hoặc xóa sản phẩm không khả dụng để thanh toán.') }}
                    </p>
                    <a class="cart-cta cart-cta--wide" role="link" data-cart-checkout data-href="{{ $checkoutUrl }}"
                       @if($needsReview) aria-disabled="true" @else href="{{ $checkoutUrl }}" @endif>
                        {{ site_t('Thanh toán') }}
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </aside>
            </div>

            <section class="cart-card cart-empty" data-cart-empty aria-labelledby="cart-empty-title"
                     @unless($items->isEmpty()) hidden @endunless>
                <div class="cart-empty__icon" aria-hidden="true"><i class="fa-solid fa-bag-shopping"></i></div>
                <h2 id="cart-empty-title" tabindex="-1">{{ site_t('Không có sản phẩm trong giỏ hàng') }}</h2>
                <p>{{ site_t('Khám phá và lựa chọn sản phẩm tại cửa hàng Thép Xanh Nam Định FC.') }}</p>
                <a class="cart-cta" href="{{ $storeUrl }}">
                    {{ site_t('Đến cửa hàng') }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </section>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('js/cart.js') }}?v={{ filemtime(public_path('js/cart.js')) }}" defer></script>
@endsection
