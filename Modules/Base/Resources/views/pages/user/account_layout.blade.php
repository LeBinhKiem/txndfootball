@extends('sell::layouts.master')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/account-settings.css') }}?v={{ filemtime(public_path('css/account-settings.css')) }}">
@endsection

@section('script')
    <script src="{{ asset('js/account-settings.js') }}?v={{ filemtime(public_path('js/account-settings.js')) }}" defer></script>
@endsection

@section('content')
    <div class="account-settings">
        <div class="container account-settings__container">
            <header class="account-hero">
                <div class="account-hero__copy">
                    <p class="account-hero__eyebrow">{{ site_t('Cài đặt tài khoản') }}</p>
                    <h1>@yield('title')</h1>
                    <p>@yield('meta_description')</p>
                </div>
                <div class="account-hero__art" aria-hidden="true">
                    <i class="@yield('account_icon')"></i>
                </div>
            </header>

            <div class="account-settings__grid">
                @include('base::pages.user.includes.inc_tab')
                @yield('account_content')
            </div>
        </div>
    </div>
@endsection
