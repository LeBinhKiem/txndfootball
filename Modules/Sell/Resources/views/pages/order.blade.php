@extends('sell::layouts.master')

@section('title', site_t('Đơn hàng của tôi'))
@section('meta_description', site_t('Xem lịch sử mua sắm, trạng thái đơn hàng và thông tin giao hàng tại cửa hàng Thép Xanh Nam Định FC.'))
@section('robots', 'noindex, nofollow')
@section('canonical', route('get.sell.order'))

@section('css')
    <style>
        .orders-page { background: var(--site-night-soft, #f4f7fb); color: var(--site-night-ink, #1d344d); padding: 38px 0 72px; }
        .orders-page__inner { max-width: 1100px; }
        .orders-breadcrumb { font-size: 14px; margin-bottom: 24px; }
        .orders-breadcrumb ol { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; margin: 0; padding: 0; }
        .orders-breadcrumb li + li::before { color: #92a4b5; content: '/'; margin-right: 8px; }
        .orders-breadcrumb a { color: var(--site-night-link, #4c6680); text-decoration: none; }
        .orders-breadcrumb a:hover { color: var(--site-night-link, #245b94); text-decoration: underline; }
        .orders-breadcrumb [aria-current] { color: var(--site-night-ink, #1d344d); font-weight: 700; }
        .orders-heading { margin-bottom: 28px; }
        .orders-heading h1 { font-size: clamp(28px, 3vw, 38px); font-weight: 800; letter-spacing: -.035em; margin: 0 0 8px; }
        .orders-heading p { color: var(--site-night-link, #5b7087); margin: 0; }
        .orders-list { display: grid; gap: 22px; }
        .order-card { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 18px; box-shadow: 0 12px 34px rgba(28, 64, 103, .06); overflow: hidden; }
        .order-card__header { align-items: flex-start; border-bottom: 1px solid var(--site-night-border, #e7eef4); display: flex; gap: 16px; justify-content: space-between; padding: 24px 26px; }
        .order-card__eyebrow { color: var(--site-night-link, #667c90); font-size: 14px; font-weight: 700; margin: 0 0 4px; }
        .order-card__header h2 { color: var(--site-night-ink, #1d344d); font-size: 22px; font-weight: 800; margin: 0 0 5px; }
        .order-card__date { color: var(--site-night-link, #62788d); font-size: 14px; margin: 0; }
        .order-status { border-radius: 999px; display: inline-flex; flex: none; font-size: 14px; font-weight: 700; line-height: 1.3; padding: 8px 13px; }
        .order-status--pending { background: var(--site-night-negative-surface, #fff3d9); color: var(--site-night-muted, #765111); }
        .order-status--confirmed { background: var(--site-night-soft, #eaf3fc); color: var(--site-night-link, #245b94); }
        .order-status--success { background: var(--site-night-positive-surface, #e4f5ec); color: var(--site-night-link, #1c7044); }
        .order-status--cancelled, .order-status--failed { background: var(--site-night-soft, #fcebed); color: var(--site-night-negative, #a52e3a); }
        .order-status--unknown { background: var(--site-night-soft, #edf2f6); color: var(--site-night-link, #41586e); }
        .order-card__body { display: grid; gap: 26px; grid-template-columns: minmax(0, 1fr) minmax(270px, .55fr); padding: 24px 26px; }
        .order-card h3 { color: var(--site-night-ink, #1d344d); font-size: 18px; font-weight: 750; margin: 0 0 16px; }
        .order-products { list-style: none; margin: 0; padding: 0; }
        .order-product { border-top: 1px solid var(--site-night-border, #e9eef4); display: grid; gap: 14px; grid-template-columns: 72px minmax(0, 1fr) auto; padding: 16px 0; }
        .order-product:first-child { border-top: 0; padding-top: 0; }
        .order-product:last-child { padding-bottom: 0; }
        .order-product__image { align-items: center; background: var(--site-night-surface, #f5f8fb); border: 1px solid var(--site-night-border, #e6edf4); border-radius: 10px; display: flex; height: 72px; justify-content: center; overflow: hidden; width: 72px; }
        .order-product__image img { height: 100%; object-fit: contain; width: 100%; }
        .order-product__name { font-size: 16px; font-weight: 700; line-height: 1.4; margin: 0; }
        .order-product__meta { color: var(--site-night-link, #667c90); font-size: 14px; margin: 5px 0 0; }
        .order-product__total { font-size: 15px; font-weight: 700; text-align: right; white-space: nowrap; }
        .order-details { background: var(--site-night-surface, #f7f9fc); border-radius: 12px; padding: 20px; }
        .order-details dl { margin: 0; }
        .order-details dl > div { display: flex; gap: 12px; justify-content: space-between; margin-top: 13px; }
        .order-details dl > div:first-child { margin-top: 0; }
        .order-details dt { color: var(--site-night-link, #667c90); flex: 0 0 106px; font-size: 14px; font-weight: 500; }
        .order-details dd { font-size: 15px; font-weight: 650; margin: 0; min-width: 0; overflow-wrap: anywhere; text-align: right; }
        .order-details .order-details__total { border-top: 1px solid var(--site-night-border, #dfe7ef); margin-top: 18px; padding-top: 18px; }
        .order-details__total dt { color: var(--site-night-ink, #1d344d); font-size: 16px; font-weight: 700; }
        .order-details__total dd { color: var(--site-night-link, #245b94); font-size: 19px; font-weight: 800; white-space: nowrap; }
        .order-details__pay { background: #a50064; border-radius: 10px; color: #fff; display: block; font-weight: 700; margin-top: 20px; padding: 12px 16px; text-align: center; text-decoration: none; }
        .order-details__pay:hover { background: #85004f; color: #fff; }
        .orders-empty { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 18px; padding: 56px 24px; text-align: center; }
        .orders-empty i { color: #9bb1c5; font-size: 42px; margin-bottom: 18px; }
        .orders-empty h2 { font-size: 22px; font-weight: 800; margin: 0 0 8px; }
        .orders-empty p { color: var(--site-night-link, #667c90); margin-bottom: 20px; }
        .orders-empty a { background: #3271b5; border-radius: 10px; color: #fff; display: inline-block; font-weight: 700; padding: 12px 22px; text-decoration: none; }
        .orders-empty a:hover { background: #245b94; color: #fff; }
        .orders-pagination { display: flex; justify-content: center; margin-top: 30px; }
        @media (max-width: 991px) { .order-card__body { grid-template-columns: 1fr; } }
        @media (max-width: 575px) { .orders-page { padding: 24px 0 48px; } .order-card { border-radius: 14px; } .order-card__header, .order-card__body { padding: 20px 18px; } .order-card__header { flex-wrap: wrap; } .order-product { grid-template-columns: 64px minmax(0, 1fr); } .order-product__image { height: 64px; width: 64px; } .order-product__total { grid-column: 2; text-align: left; } .order-details { padding: 18px; } }
    </style>
@stop

@section('content')
    @php
        $statuses = \Modules\Products\Enums\OrderEnum::ARR_STATUS;
        $statusClasses = [-1 => 'cancelled', 0 => 'pending', 1 => 'confirmed', 2 => 'success', 3 => 'failed'];
    @endphp
    <div class="orders-page">
        <div class="container orders-page__inner">
            <nav class="orders-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                <ol>
                    <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                    <li aria-current="page">{{ site_t('Đơn hàng của tôi') }}</li>
                </ol>
            </nav>
            <header class="orders-heading">
                <h1>{{ site_t('Đơn hàng của tôi') }}</h1>
                <p>{{ site_t('Theo dõi trạng thái và xem lại thông tin các đơn hàng đã đặt.') }}</p>
            </header>

            @if($items->count() > 0)
                <div class="orders-list">
                    @foreach($items as $item)
                        @php
                            $products = json_decode($item->product_json, true);
                            $products = is_array($products) ? $products : [];
                            $statusKey = (int) $item->status;
                            $statusText = site_t($statuses[$statusKey]['text'] ?? 'Đang cập nhật');
                            if ($item->payment === 'MoMo' && $statusKey === 0) {
                                $statusText = site_t('Chờ đối chiếu thanh toán');
                            }
                            $statusClass = $statusClasses[$statusKey] ?? 'unknown';
                        @endphp
                        <article class="order-card" aria-labelledby="order-{{ $item->id }}-heading">
                            <header class="order-card__header">
                                <div>
                                    <p class="order-card__eyebrow">{{ site_t('Đơn hàng') }}</p>
                                    <h2 id="order-{{ $item->id }}-heading">#{{ $item->id }}</h2>
                                    <p class="order-card__date">{{ site_t('Đặt ngày') }} <time datetime="{{ date('c', strtotime($item->created_at)) }}">{{ date('d/m/Y H:i', strtotime($item->created_at)) }}</time></p>
                                </div>
                                <span class="order-status order-status--{{ $statusClass }}">{{ $statusText }}</span>
                            </header>
                            <div class="order-card__body">
                                <section aria-labelledby="order-{{ $item->id }}-products">
                                    <h3 id="order-{{ $item->id }}-products">{{ site_t('Sản phẩm đã đặt') }}</h3>
                                    @if(count($products) > 0)
                                        <ul class="order-products">
                                            @foreach($products as $product)
                                                <li class="order-product">
                                                    <div class="order-product__image">
                                                        <img src="{{ render_url_upload($product['image'] ?? '') }}" alt="" loading="lazy" width="72" height="72" onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
                                                    </div>
                                                    <div>
                                                        <p class="order-product__name">{{ $product['name'] ?? site_t('Sản phẩm') }}</p>
                                                        <p class="order-product__meta">{{ number_format((float) ($product['price'] ?? 0)) }} {{ site_t('VNĐ ×') }} {{ (int) ($product['amount'] ?? 0) }}</p>
                                                    </div>
                                                    <div class="order-product__total">{{ number_format((float) ($product['price'] ?? 0) * (int) ($product['amount'] ?? 0)) }} {{ site_t('VNĐ') }}</div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="order-product__meta">{{ site_t('Chưa có thông tin sản phẩm.') }}</p>
                                    @endif
                                </section>
                                <section class="order-details" aria-labelledby="order-{{ $item->id }}-details">
                                    <h3 id="order-{{ $item->id }}-details">{{ site_t('Thông tin giao hàng') }}</h3>
                                    <dl>
                                        <div><dt>{{ site_t('Người nhận') }}</dt><dd>{{ $item->name }}</dd></div>
                                        <div><dt>{{ site_t('Điện thoại') }}</dt><dd>{{ $item->number_phone }}</dd></div>
                                        <div><dt>{{ site_t('Địa chỉ') }}</dt><dd>{{ $item->address }}</dd></div>
                                        <div><dt>{{ site_t('Thanh toán') }}</dt><dd>{{ site_t($item->payment ?? '') }}</dd></div>
                                        <div class="order-details__total"><dt>{{ site_t('Tổng cộng') }}</dt><dd>{{ number_format($item->total) }} {{ site_t('VNĐ') }}</dd></div>
                                    </dl>
                                    @if($item->payment === 'MoMo' && in_array($statusKey, [0, 1], true))
                                        <a class="order-details__pay" href="{{ route('get.sell.momo', $item->id) }}">{{ site_t('Xem mã QR thanh toán MoMo') }}</a>
                                    @endif
                                </section>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if($items->hasPages())
                    <div class="orders-pagination">{{ $items->links() }}</div>
                @endif
            @else
                <div class="orders-empty">
                    <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                    <h2>{{ site_t('Bạn chưa có đơn hàng nào') }}</h2>
                    <p>{{ site_t('Khám phá sản phẩm của câu lạc bộ và chọn món đồ bạn yêu thích.') }}</p>
                    <a href="{{ route('get.sell.search') }}">{{ site_t('Đến cửa hàng') }}</a>
                </div>
            @endif
        </div>
    </div>
@stop
