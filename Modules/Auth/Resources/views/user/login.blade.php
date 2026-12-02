@extends('auth::user.layouts.auth_base')

@section("title", site_t('Đăng nhập'))

@section('content')
    <div class="auth-form-wrap">
        <div class="auth-heading">
            <span class="auth-heading__eyebrow">{{ site_t('Khu vực cổ động viên') }}</span>
            <h2>{{ site_t('Chào mừng trở lại!') }}</h2>
            <p>{{ site_t('Đăng nhập để tiếp tục đồng hành cùng đội bóng Thành Nam.') }}</p>
        </div>

        <form method="post" action="{{ route('post.auth_user.login', ['article' => $articleSlug ?? null]) }}" class="auth-form">
            @csrf
            <div class="auth-field form-group {{ has_error($errors, "name") }}">
                <label for="login-name" class="form-label">{{ site_t('Tài khoản') }}</label>
                <div class="auth-input">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <input type="text" id="login-name" class="form-control" name="name"
                           placeholder="{{ site_t('Nhập tên tài khoản') }}" value="{{ old_input("name") }}"
                           autocomplete="username" autofocus required>
                </div>
                {!! get_error($errors, "name") !!}
            </div>

            <div class="auth-field form-group {{ has_error($errors, "password") }}">
                <label for="password" class="form-label">{{ site_t('Mật khẩu') }}</label>
                <div class="auth-input field-password">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="{{ site_t('Nhập mật khẩu') }}" autocomplete="current-password" required>
                    <button type="button" class="show-password" data-target="password"
                            aria-label="{{ site_t('Hiện mật khẩu') }}" aria-pressed="false">
                        <i class="fa-regular icon-not-show fa-eye-slash" aria-hidden="true"></i>
                        <i class="fa-regular icon-show fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
                {!! get_error($errors, "password") !!}
            </div>

            <div class="auth-form__options">
                <label class="auth-check" for="remember">
                    <input type="checkbox" name="remember" value="1" id="remember"
                           {{ old_checked("remember", [], 1) }}>
                    <span>{{ site_t('Ghi nhớ đăng nhập') }}</span>
                </label>
                <a href="{{ route("get.auth_user.forget_password") }}">{{ site_t('Quên mật khẩu?') }}</a>
            </div>

            <button type="submit" class="auth-submit">
                <span>{{ site_t('Đăng nhập') }}</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
        </form>

        <div class="auth-divider"><span>{{ site_t('Thành Nam chung một nhịp') }}</span></div>

        <p class="auth-switch">
            {{ site_t('Bạn chưa có tài khoản?') }}
            <a href="{{ route("get.auth_user.register") }}">{{ site_t('Đăng ký ngay') }}</a>
        </p>
    </div>
@endsection
