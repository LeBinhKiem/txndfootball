@php
    $admin = get_admin();
    $clubLogo = asset('storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png');
    $adminNavigation = config('settings.sidebar');
    [, $sectionKey, $pageAction] = explode('.', Route::currentRouteName());
    $adminSection = collect($adminNavigation)->collapse()->firstWhere('key', $sectionKey);
    $sectionLabel = $adminSection['label'] ?? 'Quản trị';
    $sectionRoute = $adminSection ? 'get.' . $sectionKey . '.index' : 'get.home.index';
    $subject = $adminSection['subject'] ?? '';
    $pageTitle = [
        'create' => 'Thêm ' . $subject,
        'edit' => 'Chỉnh sửa ' . $subject,
        'preview' => 'Xem ' . $subject,
        'detail' => 'Chi tiết đơn hàng #' . request()->route('id'),
        'setting' => 'Tài khoản của tôi',
        'updatePassword' => 'Đặt lại mật khẩu quản trị viên',
    ][$pageAction] ?? $sectionLabel;
    $dashboard = $sectionKey === 'home';
    $description = $pageAction === 'index' ? ($adminSection['description'] ?? '') : '';
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d2037">
    <meta name="description" content="{{ $description ?: $pageTitle . ' · Cổng quản trị Thép Xanh Nam Định.' }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $__env->yieldContent('page_title', $pageTitle) }} | Quản trị Thép Xanh Nam Định</title>
    <link rel="icon" type="image/png" href="{{ $clubLogo }}">
    <link rel="stylesheet" href="{{ asset('vendor/base/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/font-awesome/all.min.css') }}">
    @yield('css')
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css') }}?v={{ filemtime(public_path('css/admin-responsive.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/site-notifications.css') }}?v={{ filemtime(public_path('css/site-notifications.css')) }}">
</head>
<body class="admin-page">
<a class="admin-skip" href="#admin-main">Chuyển đến nội dung chính</a>
<div class="admin-shell">
    @include('base::layouts.components.sidebar')
    <div class="admin-workspace">
        @include('base::layouts.components.header')
        <main class="admin-main" id="admin-main" tabindex="-1">
            @if($dashboard || $pageAction === 'preview')
                @yield('content')
            @else
                <header class="admin-page-heading">
                    <div>
                        <h1 id="page-title">{{ $pageTitle }}</h1>
                        @if($description)
                            <p>{{ $description }}</p>
                        @endif
                    </div>
                    @hasSection('page_actions')
                        <div class="admin-page-actions">@yield('page_actions')</div>
                    @endif
                </header>
                <div class="admin-panel">
                    @yield('content')
                </div>
            @endif
        </main>
        @include('base::layouts.components.footer')
    </div>
</div>
@include('base::layouts.includes.notifications', ['adminNotifications' => true])
<script src="{{ asset('plugins/jquery/jquery.js') }}"></script>
<script src="{{ asset('vendor/base/js/base.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/admin-ui.js') }}?v={{ filemtime(public_path('js/admin-ui.js')) }}"></script>
@yield('script')
</body>
</html>
