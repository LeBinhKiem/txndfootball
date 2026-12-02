@php
    $siteLocale = app()->getLocale();
    $showMemberNotifications = get_user() && get_user()->status != 0;
    $privatePage = site_route_is('get.sell.cart', 'get.sell.checkout', 'get.sell.order', 'get.sell.momo', 'get.user.*');
    $robots = $__env->yieldContent('robots', $privatePage ? 'noindex, nofollow' : 'index, follow, max-image-preview:large');
    $canonical = $__env->yieldContent('canonical', url()->current());
@endphp
<!doctype html>
<html lang="{{ $siteLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#fafdff">
    <script src="{{ asset('js/site-theme.js') }}?v={{ filemtime(public_path('js/site-theme.js')) }}"></script>
    <meta name="description" content="{{ $__env->yieldContent('meta_description', site_t('Trang thông tin chính thức của Câu lạc bộ bóng đá Thép Xanh Nam Định.')) }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">
    @unless(str_contains($robots, 'noindex'))
        @foreach(['vi', 'en', 'x-default'] as $language)
            <link rel="alternate" hreflang="{{ $language }}" href="{{ \App\Support\SiteLocale::url($language, $canonical) }}">
        @endforeach
    @endunless
    <meta property="og:site_name" content="Thép Xanh Nam Định FC">
    <meta property="og:locale" content="{{ $siteLocale === 'en' ? 'en_US' : 'vi_VN' }}">
    <title>{{ $__env->yieldContent('title', site_t('Trang chủ')) }} | Thép Xanh Nam Định FC</title>
    @yield('head')
    <link rel="stylesheet" href="{{ asset('vendor/base/css/site-base.min.css') }}?v={{ filemtime(public_path('vendor/base/css/site-base.min.css')) }}">
    <link rel="stylesheet" href='{{ asset("plugins/font-awesome/all.min.css") }}'>
    @yield('css')
    <style>
        .btn-primary-web {
            background-color: rgb(50 113 181);
            color: white;
        }

        .btn-primary-web:hover {
            background-color: rgb(50 113 181);
            color: white;
        }

        .text-primary-web {
            color: var(--site-night-link, rgb(50 113 181)) !important;
        }

        .strikethrough {
            text-decoration: line-through;
        }

        .bg-primary-web {
            background-color: rgb(50 113 181)
        }

        .second-row-dot {
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            display: -webkit-box;
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/site-theme.css') }}?v={{ filemtime(public_path('css/site-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/site-notifications.css') }}?v={{ filemtime(public_path('css/site-notifications.css')) }}">
    @if($showMemberNotifications)
        <link rel="stylesheet" href="{{ asset('css/member-notifications.css') }}?v={{ filemtime(public_path('css/member-notifications.css')) }}">
    @endif
    
</head>
<body>
@php
    $info = $info ?? \Illuminate\Support\Facades\Cache::remember(
        'sell.site_info.v1',
        now()->addMinutes(10),
        static function () {
            return \Illuminate\Support\Facades\DB::table('info')->first();
        }
    );
@endphp
<div class="header-content d-flex flex-column">

    @include("sell::layouts.includes.header")

    <main class="content site-main bg-white" id="site-content" tabindex="-1">
        @yield("content")
    </main>
    
    @include("sell::layouts.includes.footer")
</div>
<script src="{{ asset("/plugins/jquery/jquery.js") }}"></script>
<script src="{{ asset("/plugins/bootstrap/bootstrap.bundle.min.js") }}"></script>
@include('base::layouts.includes.notifications')

<script src="{{ asset('js/site-navigation.js') }}?v={{ filemtime(public_path('js/site-navigation.js')) }}"></script>
@if($showMemberNotifications)
    <script src="{{ asset('js/member-notifications.js') }}?v={{ filemtime(public_path('js/member-notifications.js')) }}" defer></script>
@endif
@yield('script')
</body>
</html>
