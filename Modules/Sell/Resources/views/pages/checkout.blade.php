@extends('sell::layouts.master')

@section('title', site_t('Thanh toán đơn hàng'))
@section('meta_description', site_t('Kiểm tra sản phẩm, điền thông tin nhận hàng và chọn phương thức thanh toán tại cửa hàng Thép Xanh Nam Định FC.'))
@section('robots', 'noindex, nofollow')
@section('canonical', route('get.sell.checkout'))

@section('css')
    <style>
        .checkout-page { background: var(--site-night-soft, #f4f7fb); color: var(--site-night-ink, #1d344d); padding: 38px 0 72px; }
        .checkout-page__inner { max-width: 1200px; }
        .checkout-breadcrumb { font-size: 14px; margin-bottom: 24px; }
        .checkout-breadcrumb ol { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; margin: 0; padding: 0; }
        .checkout-breadcrumb li + li::before { color: #92a4b5; content: '/'; margin-right: 8px; }
        .checkout-breadcrumb a { color: var(--site-night-link, #4c6680); text-decoration: none; }
        .checkout-breadcrumb a:hover { color: var(--site-night-link, #245b94); text-decoration: underline; }
        .checkout-breadcrumb [aria-current] { color: var(--site-night-ink, #1d344d); font-weight: 700; }
        .checkout-heading { margin-bottom: 28px; }
        .checkout-heading h1 { font-size: clamp(28px, 3vw, 38px); font-weight: 800; letter-spacing: -.035em; margin: 0 0 8px; }
        .checkout-heading p { color: var(--site-night-link, #5b7087); margin: 0; }
        .checkout-grid { align-items: start; display: grid; gap: 24px; grid-template-columns: minmax(0, 1.35fr) minmax(320px, 1fr); }
        .checkout-form { display: grid; gap: 20px; min-width: 0; }
        .checkout-card { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 18px; box-shadow: 0 12px 34px rgba(28, 64, 103, .06); padding: 26px; }
        .checkout-card__heading { align-items: flex-start; display: flex; gap: 14px; margin-bottom: 22px; }
        .checkout-card__icon { align-items: center; background: var(--site-night-soft, #eaf3fc); border-radius: 12px; color: var(--site-night-link, #245b94); display: inline-flex; flex: 0 0 42px; height: 42px; justify-content: center; }
        .checkout-card h2 { color: var(--site-night-ink, #1d344d); font-size: 21px; font-weight: 750; line-height: 1.25; margin: 0; }
        .checkout-card__heading p { color: var(--site-night-link, #667c90); font-size: 14px; line-height: 1.5; margin: 5px 0 0; }
        .checkout-fields { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .checkout-field--full { grid-column: 1 / -1; }
        .checkout-field label { color: var(--site-night-link, #314a63); display: block; font-size: 15px; font-weight: 700; margin-bottom: 8px; }
        .checkout-field .required-mark { color: var(--site-night-negative, #c13c45); }
        .checkout-field .form-control { border: 1px solid var(--site-night-border, #cad7e3); border-radius: 10px; color: var(--site-night-ink, #1d344d); font-size: 16px; min-height: 48px; padding: 11px 14px; }
        .checkout-field textarea.form-control { min-height: 110px; resize: vertical; }
        .checkout-field .form-control:focus { border-color: #3271b5; box-shadow: 0 0 0 3px rgba(50, 113, 181, .16); }
        .checkout-field .form-control::placeholder { color: var(--site-night-link, #8194a6); }
        .checkout-field .text-danger, .checkout-payment .text-danger { font-size: 14px; }
        .checkout-payment { border: 0; margin: 0; min-width: 0; padding: 0; }
        .checkout-payment__options { display: grid; gap: 12px; }
        .checkout-payment__option { align-items: flex-start; border: 1px solid var(--site-night-border, #cbd8e4); border-radius: 12px; cursor: pointer; display: flex; gap: 13px; padding: 16px; transition: border-color .15s, background-color .15s, box-shadow .15s; }
        .checkout-payment__option:hover { border-color: #3271b5; }
        .checkout-payment__option:has(input:checked) { background: var(--site-night-surface, #f2f8ff); border-color: #3271b5; box-shadow: 0 0 0 2px rgba(50, 113, 181, .11); }
        .checkout-payment__option:focus-within { outline: 2px solid #3271b5; outline-offset: 2px; }
        .checkout-payment__option input { accent-color: #3271b5; flex: none; height: 18px; margin-top: 3px; width: 18px; }
        .checkout-payment__option strong { color: var(--site-night-ink, #1d344d); display: block; font-size: 16px; }
        .checkout-payment__option small { color: var(--site-night-link, #657b90); display: block; font-size: 14px; line-height: 1.45; margin-top: 3px; }
        .checkout-payment__note { background: var(--site-night-surface, #f4f8fc); border-radius: 10px; color: var(--site-night-link, #526b83); font-size: 14px; line-height: 1.5; margin: 16px 0 0; padding: 12px 14px; }
        .checkout-summary { position: sticky; top: calc(var(--site-header-height) + 22px); }
        .checkout-summary .checkout-card__heading { margin-bottom: 6px; }
        .checkout-summary__edit { color: var(--site-night-link, #245b94); display: inline-block; font-size: 14px; font-weight: 700; margin: 0 0 12px 56px; text-decoration: none; }
        .checkout-summary__edit:hover { text-decoration: underline; }
        .checkout-items { list-style: none; margin: 0; padding: 0; }
        .checkout-item { border-top: 1px solid var(--site-night-border, #e8eef4); display: grid; gap: 14px; grid-template-columns: 72px minmax(0, 1fr) auto; padding: 18px 0; }
        .checkout-item__image { align-items: center; background: var(--site-night-surface, #f5f8fb); border: 1px solid var(--site-night-border, #e6edf4); border-radius: 10px; display: flex; height: 72px; justify-content: center; overflow: hidden; width: 72px; }
        .checkout-item__image img { height: 100%; object-fit: contain; width: 100%; }
        .checkout-item__name { color: var(--site-night-ink, #1d344d); display: block; font-weight: 700; line-height: 1.4; text-decoration: none; }
        .checkout-item__name:hover { color: var(--site-night-link, #245b94); text-decoration: underline; }
        .checkout-item__meta { color: var(--site-night-link, #667c90); font-size: 14px; margin-top: 5px; }
        .checkout-item__price { font-size: 15px; font-weight: 700; text-align: right; white-space: nowrap; }
        .checkout-totals { border-top: 1px solid var(--site-night-border, #dfe8f0); padding-top: 18px; }
        .checkout-totals__row { display: flex; gap: 14px; justify-content: space-between; margin-bottom: 10px; }
        .checkout-totals__row span:first-child { color: var(--site-night-link, #5b7087); }
        .checkout-totals__row--grand { align-items: baseline; border-top: 1px solid var(--site-night-border, #e8eef4); font-size: 19px; font-weight: 800; margin: 16px 0 0; padding-top: 18px; }
        .checkout-totals__row--grand span:first-child { color: var(--site-night-ink, #1d344d); }
        .checkout-totals__row--grand span:last-child { color: var(--site-night-link, #245b94); white-space: nowrap; }
        .checkout-submit { background: #3271b5; border: 1px solid #3271b5; border-radius: 11px; color: #fff; display: inline-flex; font-size: 17px; font-weight: 750; justify-content: center; line-height: 1.3; margin-top: 22px; padding: 14px 18px; text-align: center; text-decoration: none; width: 100%; }
        .checkout-submit:hover, .checkout-submit:focus { background: #245b94; border-color: #245b94; color: #fff; text-decoration: none; }
        .checkout-submit:focus-visible { outline: 3px solid #8cbce8; outline-offset: 3px; }
        .checkout-assurance { align-items: flex-start; color: var(--site-night-link, #61778c); display: flex; font-size: 14px; gap: 9px; line-height: 1.5; margin: 14px 0 0; }
        .checkout-assurance i { color: var(--site-night-link, #3271b5); margin-top: 3px; }
        .checkout-empty { color: var(--site-night-link, #5b7087); padding: 20px 0 6px; text-align: center; }
        .checkout-empty i { color: #9bb1c5; display: block; font-size: 36px; margin-bottom: 12px; }
        .checkout-empty a { color: var(--site-night-link, #245b94); font-weight: 700; }
        @media (max-width: 991px) { .checkout-grid { grid-template-columns: 1fr; } .checkout-summary { position: static; } }
        @media (max-width: 575px) { .checkout-page { padding: 24px 0 48px; } .checkout-card { border-radius: 14px; padding: 20px 18px; } .checkout-fields { grid-template-columns: 1fr; } .checkout-item { grid-template-columns: 64px minmax(0, 1fr); } .checkout-item__image { height: 64px; width: 64px; } .checkout-item__price { grid-column: 2; text-align: left; } .checkout-summary__edit { margin-left: 0; } }
    </style>
@stop

@section('content')
    @php
        $orderItems = [];
        $total = 0;
        $quantity = 0;
        foreach ($carts as $cart) {
            $product = $cart->product;
            if (!$product) continue;
            $unitPrice = (int) round($product->price * (100 - $product->percent_sale) / 100);
            $orderItems[] = ['product' => $product, 'amount' => $cart->amount, 'unit_price' => $unitPrice, 'subtotal' => $unitPrice * $cart->amount];
            $total += $unitPrice * $cart->amount;
            $quantity += $cart->amount;
        }
        $momoSelected = old('payment') === 'MoMo';
    @endphp

    <div class="checkout-page">
        <div class="container checkout-page__inner">
            <nav class="checkout-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                <ol>
                    <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                    <li><a href="{{ route('get.sell.cart') }}">{{ site_t('Giỏ hàng') }}</a></li>
                    <li aria-current="page">{{ site_t('Thanh toán') }}</li>
                </ol>
            </nav>
            <header class="checkout-heading">
                <h1>{{ site_t('Thanh toán đơn hàng') }}</h1>
                <p>{{ site_t('Kiểm tra đơn hàng và hoàn tất thông tin nhận hàng của bạn.') }}</p>
            </header>

            @if($errors->has('cart'))
                <div class="site-inline-notice mb-3" data-notice-type="error" role="alert" data-nosnippet>
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span>{{ $errors->first('cart') }}</span>
                </div>
            @endif

            <div class="checkout-grid">
                @if(count($orderItems) > 0)
                    <form class="checkout-form" id="checkout-form" action="{{ route('post.sell.payment') }}" method="post">
                        @csrf
                        <section class="checkout-card" aria-labelledby="customer-heading">
                            <div class="checkout-card__heading">
                                <span class="checkout-card__icon" aria-hidden="true"><i class="fa-regular fa-user"></i></span>
                                <div><h2 id="customer-heading">{{ site_t('Thông tin nhận hàng') }}</h2><p>{{ site_t('Chúng tôi sẽ dùng thông tin này để liên hệ và giao đơn hàng.') }}</p></div>
                            </div>
                            <div class="checkout-fields">
                                <div class="checkout-field {{ has_error($errors, 'name') }}">
                                    <label for="checkout-name">{{ site_t('Họ và tên') }} <span class="required-mark" aria-hidden="true">*</span></label>
                                    <input id="checkout-name" class="form-control" type="text" name="name" value="{{ old('name', $user->full_name ?? '') }}" autocomplete="name" placeholder="{{ site_t('Nhập họ và tên') }}" required>
                                    {!! get_error($errors, 'name') !!}
                                </div>
                                <div class="checkout-field {{ has_error($errors, 'number_phone') }}">
                                    <label for="checkout-phone">{{ site_t('Số điện thoại') }} <span class="required-mark" aria-hidden="true">*</span></label>
                                    <input id="checkout-phone" class="form-control" type="tel" name="number_phone" value="{{ old_input('number_phone', $user) }}" autocomplete="tel" inputmode="tel" placeholder="{{ site_t('Ví dụ: 0835787300') }}" required>
                                    {!! get_error($errors, 'number_phone') !!}
                                </div>
                                <div class="checkout-field checkout-field--full {{ has_error($errors, 'address') }}">
                                    <label for="checkout-address">{{ site_t('Địa chỉ nhận hàng') }} <span class="required-mark" aria-hidden="true">*</span></label>
                                    <textarea id="checkout-address" class="form-control" name="address" autocomplete="street-address" placeholder="{{ site_t('Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố') }}" required>{{ old('address', $user->short_desc ?? '') }}</textarea>
                                    {!! get_error($errors, 'address') !!}
                                </div>
                            </div>
                        </section>

                        <section class="checkout-card" aria-labelledby="payment-heading">
                            <div class="checkout-card__heading">
                                <span class="checkout-card__icon" aria-hidden="true"><i class="fa-regular fa-credit-card"></i></span>
                                <div><h2 id="payment-heading">{{ site_t('Phương thức thanh toán') }}</h2><p>{{ site_t('Chọn cách thanh toán thuận tiện cho bạn.') }}</p></div>
                            </div>
                            <fieldset class="checkout-payment {{ has_error($errors, 'payment') }}">
                                <legend class="visually-hidden">{{ site_t('Chọn phương thức thanh toán') }}</legend>
                                <div class="checkout-payment__options">
                                    <label class="checkout-payment__option" for="checkout-cash">
                                        <input id="checkout-cash" type="radio" name="payment" value="Tiền mặt" {{ $momoSelected ? '' : 'checked' }}>
                                        <span><strong>{{ site_t('Thanh toán khi nhận hàng') }}</strong><small>{{ site_t('Trả tiền mặt khi đơn hàng được giao đến bạn.') }}</small></span>
                                    </label>
                                    <label class="checkout-payment__option" for="checkout-momo">
                                        <input id="checkout-momo" type="radio" name="payment" value="MoMo" {{ $momoSelected ? 'checked' : '' }}>
                                        <span><strong>{{ site_t('Quét mã QR MoMo') }}</strong><small>{{ site_t('Đặt hàng để nhận mã QR có sẵn số tiền cần thanh toán.') }}</small></span>
                                    </label>
                                </div>
                                {!! get_error($errors, 'payment') !!}
                            </fieldset>
                            <p class="checkout-payment__note" id="checkout-payment-note" aria-live="polite"></p>
                        </section>
                    </form>
                @else
                    <div class="checkout-card checkout-empty">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                        <p>{{ site_t('Giỏ hàng của bạn đang trống.') }}</p>
                        <a href="{{ route('get.sell.search') }}">{{ site_t('Tiếp tục mua sắm') }}</a>
                    </div>
                @endif

                <aside class="checkout-card checkout-summary" aria-labelledby="order-heading">
                    <div class="checkout-card__heading">
                        <span class="checkout-card__icon" aria-hidden="true"><i class="fa-solid fa-bag-shopping"></i></span>
                        <div><h2 id="order-heading">{{ site_t('Đơn hàng của bạn') }}</h2><p>{{ $quantity }} {{ site_t('sản phẩm trong giỏ hàng') }}</p></div>
                    </div>
                    @if(count($orderItems) > 0)
                        <a class="checkout-summary__edit" href="{{ route('get.sell.cart') }}">{{ site_t('Chỉnh sửa giỏ hàng') }}</a>
                        <ul class="checkout-items">
                            @foreach($orderItems as $orderItem)
                                <li class="checkout-item">
                                    <a class="checkout-item__image" href="{{ route('get.sell.detail', $orderItem['product']->id) }}" aria-label="Xem {{ $orderItem['product']->name }}">
                                        <img src="{{ render_url_upload($orderItem['product']->image) }}" alt="" loading="lazy" width="72" height="72">
                                    </a>
                                    <div>
                                        <a class="checkout-item__name" href="{{ route('get.sell.detail', $orderItem['product']->id) }}">{{ $orderItem['product']->name }}</a>
                                        <div class="checkout-item__meta">{{ number_format($orderItem['unit_price']) }} {{ site_t('VNĐ ×') }} {{ $orderItem['amount'] }}</div>
                                    </div>
                                    <div class="checkout-item__price">{{ number_format($orderItem['subtotal']) }} {{ site_t('VNĐ') }}</div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="checkout-totals">
                            <div class="checkout-totals__row"><span>{{ site_t('Tạm tính') }}</span><strong>{{ number_format($total) }} {{ site_t('VNĐ') }}</strong></div>
                            <div class="checkout-totals__row checkout-totals__row--grand"><span>{{ site_t('Tổng thanh toán') }}</span><span>{{ number_format($total) }} {{ site_t('VNĐ') }}</span></div>
                        </div>
                        <button id="checkout-order-button" class="checkout-submit" type="submit" form="checkout-form">{{ site_t('Đặt hàng') }}</button>
                        <p class="checkout-assurance"><i class="fa-solid fa-lock" aria-hidden="true"></i><span>{{ site_t('Thông tin của bạn chỉ được sử dụng để xử lý đơn hàng.') }}</span></p>
                    @endif
                </aside>
            </div>
        </div>
    </div>
@stop

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const momoInput = document.getElementById('checkout-momo');
            const orderButton = document.getElementById('checkout-order-button');
            const paymentNote = document.getElementById('checkout-payment-note');
            if (!momoInput || !orderButton || !paymentNote) return;

            function updatePayment() {
                const useMomo = momoInput.checked;
                orderButton.textContent = useMomo ? @json(site_t('Đặt hàng và xem mã QR')) : @json(site_t('Đặt hàng'));
                paymentNote.textContent = useMomo
                    ? @json(site_t('Sau khi đặt hàng, hãy quét QR và kiểm tra số tiền, người nhận trước khi xác nhận chuyển tiền.'))
                    : @json(site_t('Bạn chỉ thanh toán khi nhận được đơn hàng.'));
            }

            document.querySelectorAll('input[name="payment"]').forEach(function (input) {
                input.addEventListener('change', updatePayment);
            });
            updatePayment();
        });
    </script>
@stop
