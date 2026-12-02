@php
    $clubLogo = asset('storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png');
@endphp
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d2037">
    <meta name="description" content="@yield('meta_description', 'Cổng quản trị Câu lạc bộ bóng đá Thép Xanh Nam Định.')">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Quản trị') | Thép Xanh Nam Định FC</title>
    <link rel="icon" type="image/png" href="{{ $clubLogo }}">
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/font-awesome/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/auth/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css') }}?v={{ filemtime(public_path('css/admin-responsive.css')) }}">
    @yield('css')
    <link rel="stylesheet" href="{{ asset('css/site-notifications.css') }}?v={{ filemtime(public_path('css/site-notifications.css')) }}">
</head>
<body class="body-auth admin-auth">
<main class="admin-auth-shell">
    <div class="admin-auth-photo" aria-hidden="true"></div>
    <div class="admin-auth-panel">
        <header class="admin-auth-header">
            <div class="admin-auth-brand">
                <img src="{{ $clubLogo }}" width="48" height="48" alt="">
                <span><strong>Thép Xanh Nam Định</strong><small>Cổng quản trị</small></span>
            </div>
            <a class="admin-auth-home" href="{{ route('get.sell.index') }}">
                <i class="fa-solid fa-globe" aria-hidden="true"></i><span>Trang chủ CLB</span>
            </a>
        </header>

        <div class="admin-auth-content">
            @yield('content')
        </div>
    </div>
</main>
@include('base::layouts.includes.notifications', ['adminNotifications' => true])
<script>
    document.querySelectorAll('.show-password').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';
            button.classList.toggle('active', visible);
            button.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            button.setAttribute('aria-pressed', String(visible));
        });
    });
</script>
@yield('script')
</body>
</html>
