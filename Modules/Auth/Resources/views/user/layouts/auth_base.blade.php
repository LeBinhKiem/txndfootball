<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#071c33">
    <meta name="robots" content="noindex, follow">
    <script src="{{ asset('js/site-theme.js') }}?v={{ filemtime(public_path('js/site-theme.js')) }}"></script>
    <title>@yield('title') | Thép Xanh Nam Định FC</title>
    <link rel="stylesheet" href='{{ asset("plugins/font-awesome/all.min.css") }}'>
    <link rel="stylesheet" href='{{ asset("plugins/bootstrap/bootstrap.min.css") }}'>
    <link rel="stylesheet" href='{{ asset("vendor/base/css/base.min.css") }}'>
    <link rel="stylesheet" href='{{ asset("vendor/auth/css/auth.css") }}'>
    @yield("css")
    <link rel="stylesheet" href="{{ asset('css/site-theme.css') }}?v={{ filemtime(public_path('css/site-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/site-notifications.css') }}?v={{ filemtime(public_path('css/site-notifications.css')) }}">
</head>
<body class="body-auth body-auth--user">
<main class="auth-shell">
    <section class="auth-visual"
             style="--auth-hero-image: url('{{ asset("images/background_home.jpg") }}')"
             aria-label="{{ site_t('Thép Xanh Nam Định tại sân vận động Thiên Trường') }}">
        <div class="auth-visual__pitch" aria-hidden="true"><span></span></div>

        <a class="auth-home" href="{{ route("get.sell.index") }}">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>{{ site_t('Về trang chủ') }}</span>
        </a>

        <div class="auth-visual__content">
            <div class="auth-club">
                <img class="auth-club__logo"
                     src="{{ asset("storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png") }}"
                     alt="{{ site_t('Logo Thép Xanh Nam Định FC') }}">
                <div>
                    <span class="auth-club__label">{{ site_t('Câu lạc bộ bóng đá') }}</span>
                    <strong>Thép Xanh Nam Định</strong>
                </div>
            </div>

            <div class="auth-visual__copy">
                <span class="auth-kicker"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ site_t('Niềm tự hào Thành Nam') }}</span>
                <h1>{{ site_t('Chung một niềm tin.') }}<br>{{ site_t('Chung một sắc áo.') }}</h1>
                <p>{{ site_t('Đồng hành cùng đội bóng Thành Nam trên mọi hành trình, từ khán đài Thiên Trường đến từng khoảnh khắc chiến thắng.') }}</p>
            </div>

            <div class="auth-match-strip" aria-label="{{ site_t('Thông điệp câu lạc bộ') }}">
                <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Thiên Trường</span>
                <strong>{{ site_t('RỰC LỬA THÀNH NAM') }}</strong>
                <span>1965 <i class="fa-regular fa-futbol" aria-hidden="true"></i></span>
            </div>
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-panel__inner">
            <nav class="auth-preferences" aria-label="{{ site_t('Tùy chọn hiển thị') }}">
                @include('sell::layouts.includes.preferences')
            </nav>
            <a class="auth-mobile-brand" href="{{ route("get.sell.index") }}">
                <img src="{{ asset("storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png") }}"
                     alt="{{ site_t('Logo Thép Xanh Nam Định FC') }}">
                <span>
                    <small>{{ site_t('Câu lạc bộ bóng đá') }}</small>
                    <strong>Thép Xanh Nam Định</strong>
                </span>
            </a>

            @yield("content")

            <p class="auth-panel__footer">
                <i class="fa-regular fa-futbol" aria-hidden="true"></i>
                {{ site_t('Bản sắc Thành Nam · Khát vọng chiến thắng') }}
            </p>
        </div>
    </section>
</main>

@include('base::layouts.includes.notifications')
<script>
    document.querySelectorAll('.show-password').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-target'));

            if (!input) {
                return;
            }

            var isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            button.classList.toggle('active', !isVisible);
            button.setAttribute('aria-pressed', String(!isVisible));
            button.setAttribute('aria-label', isVisible ? @json(site_t('Hiện mật khẩu')) : @json(site_t('Ẩn mật khẩu')));
        });
    });
</script>
@yield("script")
</body>
</html>
