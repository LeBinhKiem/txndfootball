@extends('sell::layouts.master')

@section('title', site_t('Thanh toán MoMo đơn hàng #') . $order->id)
@section('meta_description', site_t('Xem mã QR và thông tin thanh toán MoMo cho đơn hàng tại Thép Xanh Nam Định FC.'))
@section('robots', 'noindex, nofollow')
@section('canonical', route('get.sell.momo', $order->id))

@section('css')
    <style>
        .momo-page { background: var(--site-night-soft, #f4f7fb); color: var(--site-night-ink, #1d344d); padding: 38px 0 72px; }
        .momo-page__inner { max-width: 960px; }
        .momo-breadcrumb { font-size: 14px; margin-bottom: 24px; }
        .momo-breadcrumb ol { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; margin: 0; padding: 0; }
        .momo-breadcrumb li + li::before { color: #92a4b5; content: '/'; margin-right: 8px; }
        .momo-breadcrumb a { color: var(--site-night-link, #4c6680); text-decoration: none; }
        .momo-breadcrumb [aria-current] { font-weight: 700; }
        .momo-heading { margin-bottom: 26px; }
        .momo-heading h1 { font-size: clamp(28px, 3vw, 38px); font-weight: 800; letter-spacing: -.035em; margin: 0 0 8px; }
        .momo-heading p { color: var(--site-night-link, #5b7087); margin: 0; }
        .momo-grid { align-items: start; display: grid; gap: 22px; grid-template-columns: minmax(0, 1fr) minmax(290px, .85fr); }
        .momo-card { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 18px; box-shadow: 0 12px 34px rgba(28, 64, 103, .06); padding: 26px; }
        .momo-card h2 { font-size: 21px; font-weight: 800; margin: 0 0 16px; }
        .momo-qr { text-align: center; }
        .momo-qr__label { background: var(--site-night-soft, #fce8f4); border-radius: 999px; color: var(--site-night-negative, #9d176a); display: inline-block; font-size: 14px; font-weight: 800; margin-bottom: 16px; padding: 7px 14px; }
        .momo-qr canvas { display: block; height: auto; image-rendering: pixelated; margin: 0 auto; max-width: 100%; width: 320px; }
        .momo-qr [hidden] { display: none; }
        .momo-qr p { color: var(--site-night-link, #5b7087); font-size: 14px; line-height: 1.5; margin: 16px 0 0; }
        .momo-qr__error { background: var(--site-night-negative-surface, #fff3e7); border-radius: 10px; color: var(--site-night-warm, #80501d); padding: 16px; }
        .momo-details dl { margin: 0; }
        .momo-details dl > div { border-bottom: 1px solid var(--site-night-border, #e8eef4); padding: 13px 0; }
        .momo-details dt { color: var(--site-night-link, #60768b); font-size: 14px; font-weight: 500; margin-bottom: 4px; }
        .momo-details dd { font-size: 17px; font-weight: 750; margin: 0; overflow-wrap: anywhere; }
        .momo-details__amount dd { color: var(--site-night-negative, #9d176a); font-size: 25px; font-weight: 800; }
        .momo-details__note { background: var(--site-night-surface, #f4f8fc); border-radius: 10px; color: var(--site-night-link, #4f6880); font-size: 14px; line-height: 1.55; margin: 18px 0 0; padding: 14px; }
        .momo-steps { margin: 24px 0 0; padding-left: 22px; }
        .momo-steps li { line-height: 1.6; margin-top: 8px; }
        .momo-back { background: var(--site-night-surface, #fff); border: 1px solid #3271b5; border-radius: 10px; color: var(--site-night-link, #245b94); cursor: pointer; display: inline-block; font-weight: 700; margin-top: 14px; padding: 11px 17px; text-decoration: none; }
        .momo-back:hover { background: var(--site-night-soft, #eaf3fc); color: var(--site-night-link, #245b94); }
        .momo-back--checkout { background: #3271b5; color: #fff; margin-top: 8px; }
        .momo-back--checkout:hover { background: #245b94; color: #fff; }
        .momo-return-panel { align-items: center; background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dfe7ef); border-radius: 12px; display: flex; gap: 16px; justify-content: space-between; margin-bottom: 22px; padding: 16px 20px; }
        .momo-return-panel p { color: var(--site-night-link, #4f6880); line-height: 1.5; margin: 0; }
        .momo-return-panel .momo-back { margin-top: 0; white-space: nowrap; }
        @media (max-width: 767px) { .momo-grid { grid-template-columns: 1fr; } }
        @media (max-width: 575px) { .momo-page { padding: 24px 0 48px; } .momo-card { border-radius: 14px; padding: 20px 18px; } .momo-return-panel { align-items: stretch; flex-direction: column; } .momo-return-panel .momo-back { white-space: normal; width: 100%; } }
    </style>
@stop

@section('content')
    <div class="momo-page">
        <div class="container momo-page__inner">
            <nav class="momo-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                <ol>
                    <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                    <li><a href="{{ route('get.sell.order') }}">{{ site_t('Đơn hàng của tôi') }}</a></li>
                    <li aria-current="page">{{ site_t('Thanh toán MoMo') }}</li>
                </ol>
            </nav>
            <header class="momo-heading">
                <h1>{{ site_t('Thanh toán bằng MoMo') }}</h1>
                <p>{{ site_t('Đơn hàng #') }}{{ $order->id }} {{ site_t('đã được tạo và đang chờ đối chiếu thanh toán.') }}</p>
            </header>

            @if((int) $order->status === \Modules\Products\Enums\OrderEnum::WAITING_CONFIRM)
                <div class="momo-return-panel">
                    <p>{{ site_t('Chưa chuyển tiền? Bạn có thể hủy đơn MoMo đang chờ để khôi phục giỏ hàng và quay lại checkout.') }}</p>
                    <form action="{{ route('post.sell.momo.back', $order->id) }}" method="post">
                        @csrf
                        <button class="momo-back momo-back--checkout" type="submit">{{ site_t('Chưa chuyển tiền — quay lại checkout') }}</button>
                    </form>
                </div>
            @endif

            <div class="momo-grid">
                <section class="momo-card momo-qr" aria-labelledby="momo-qr-heading">
                    <span class="momo-qr__label">{{ site_t('Quét mã để chuyển tiền') }}</span>
                    <h2 id="momo-qr-heading">{{ site_t('Mã QR cho đơn hàng #') }}{{ $order->id }}</h2>
                    <canvas id="momo-qr-canvas" role="img" aria-label="{{ site_t('Mã QR MoMo cho đơn hàng :number', ['number' => $order->id]) }}" width="320" height="320"></canvas>
                    <p id="momo-qr-error" class="momo-qr__error" hidden>{{ site_t('Không tạo được mã QR trên thiết bị này. Bạn vẫn có thể chuyển tiền theo số MoMo, số tiền và nội dung bên cạnh.') }}</p>
                    <noscript><p class="momo-qr__error">{{ site_t('Hãy bật JavaScript để xem mã QR, hoặc chuyển tiền theo thông tin bên cạnh.') }}</p></noscript>
                    <p>{{ site_t('Mở MoMo hoặc ứng dụng ngân hàng hỗ trợ VietQR để quét mã.') }}</p>
                </section>

                <section class="momo-card momo-details" aria-labelledby="momo-details-heading">
                    <h2 id="momo-details-heading">{{ site_t('Thông tin chuyển tiền') }}</h2>
                    <dl>
                        <div class="momo-details__amount"><dt>{{ site_t('Số tiền') }}</dt><dd>{{ number_format($order->total) }} {{ site_t('VNĐ') }}</dd></div>
                        <div><dt>{{ site_t('Ngân hàng nhận') }}</dt><dd>MoMo</dd></div>
                        <div><dt>{{ site_t('Số tài khoản MoMo') }}</dt><dd>{{ \Modules\Sell\Services\MomoQrService::ACCOUNT_NUMBER }}</dd></div>
                        <div><dt>{{ site_t('Nội dung chuyển tiền') }}</dt><dd>{{ $reference }}</dd></div>
                    </dl>
                    <p class="momo-details__note">{{ site_t('Mã QR điền sẵn số tiền và nội dung chuyển tiền. Hãy kiểm tra tên người nhận, số MoMo và số tiền trong ứng dụng trước khi xác nhận. Đơn hàng chỉ được xác nhận sau khi cửa hàng đối chiếu giao dịch.') }}</p>
                    <ol class="momo-steps">
                        <li>{{ site_t('Quét mã QR hoặc chuyển đến số MoMo ở trên.') }}</li>
                        <li>{{ site_t('Giữ nguyên số tiền và nội dung') }} <strong>{{ $reference }}</strong>.</li>
                        <li>{{ site_t('Hoàn tất giao dịch trong ứng dụng và theo dõi đơn hàng của bạn.') }}</li>
                    </ol>
                    <a class="momo-back" href="{{ route('get.sell.order') }}">{{ site_t('Xem đơn hàng của tôi') }}</a>
                </section>
            </div>
        </div>
    </div>
@stop

@section('script')
    <script src="{{ asset('js/vendor/qrcode-encoder.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('momo-qr-canvas');
            const error = document.getElementById('momo-qr-error');
            if (!canvas || !error) return;

            try {
                if (!window.LocalQRCode) throw new Error('QR encoder unavailable');
                const qr = new window.LocalQRCode.QRCode(-1, window.LocalQRCode.ErrorCorrectLevel.M);
                qr.addData(@json($qrPayload));
                qr.make();

                const count = qr.getModuleCount();
                const margin = 4;
                const scale = 6;
                canvas.width = canvas.height = (count + margin * 2) * scale;
                const context = canvas.getContext('2d');
                if (!context) throw new Error('Canvas unavailable');
                context.fillStyle = '#fff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.fillStyle = '#111827';
                for (let row = 0; row < count; row++) {
                    for (let col = 0; col < count; col++) {
                        if (qr.isDark(row, col)) {
                            context.fillRect((col + margin) * scale, (row + margin) * scale, scale, scale);
                        }
                    }
                }
            } catch (exception) {
                canvas.hidden = true;
                error.hidden = false;
            }
        });
    </script>
@stop
