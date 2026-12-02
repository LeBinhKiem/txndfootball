@extends('auth::user.layouts.auth_base')

@section("title", site_t('Đăng ký'))

@section('content')
    <div class="auth-form-wrap auth-form-wrap--register">
        <div class="auth-heading">
            <span class="auth-heading__eyebrow">{{ site_t('Gia nhập cộng đồng Thành Nam') }}</span>
            <h2>{{ site_t('Tạo tài khoản') }}</h2>
            <p>{{ site_t('Trở thành một phần của cộng đồng người hâm mộ Nam Định FC.') }}</p>
        </div>

        <form method="post" action="{{ route("post.auth_user.register") }}" class="auth-form">
            @csrf
            <div class="auth-field form-group {{ has_error($errors, "full_name") }}">
                <label for="register-full-name" class="form-label">{{ site_t('Họ và tên') }} <span>*</span></label>
                <div class="auth-input">
                    <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                    <input type="text" id="register-full-name" class="form-control" name="full_name"
                           placeholder="{{ site_t('Nhập họ và tên') }}" value="{{ old_input("full_name") }}"
                           autocomplete="name" autofocus required>
                </div>
                {!! get_error($errors, "full_name") !!}
            </div>

            <div class="auth-field form-group {{ has_error($errors, "name") }}">
                <label for="register-name" class="form-label">{{ site_t('Tài khoản đăng nhập') }} <span>*</span></label>
                <div class="auth-input">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <input type="text" id="register-name" class="form-control" name="name"
                           placeholder="{{ site_t('Nhập tên tài khoản') }}" value="{{ old_input("name") }}"
                           autocomplete="username" required>
                </div>
                {!! get_error($errors, "name") !!}
            </div>

            <div class="auth-field form-group {{ has_error($errors, "email") }}">
                <label for="register-email" class="form-label">Email <span>*</span></label>
                <div class="auth-input">
                    <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                    <input type="email" id="register-email" class="form-control" name="email"
                           placeholder="{{ site_t('Nhập địa chỉ email') }}" value="{{ old_input("email") }}"
                           autocomplete="email" required>
                </div>
                {!! get_error($errors, "email") !!}
            </div>

            <div class="auth-field form-group {{ has_error($errors, "password") }}">
                <label for="password" class="form-label">{{ site_t('Mật khẩu') }} <span>*</span></label>
                <div class="auth-input field-password">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="{{ site_t('Tạo mật khẩu') }}" autocomplete="new-password" required>
                    <button type="button" class="show-password" data-target="password"
                            aria-label="{{ site_t('Hiện mật khẩu') }}" aria-pressed="false">
                        <i class="fa-regular icon-not-show fa-eye-slash" aria-hidden="true"></i>
                        <i class="fa-regular icon-show fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
                {!! get_error($errors, "password") !!}
            </div>

            <button type="submit" class="auth-submit">
                <span>{{ site_t('Đăng ký tài khoản') }}</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
        </form>

        <p class="auth-switch">
            {{ site_t('Bạn đã có tài khoản?') }}
            <a href="{{ route("get.auth_user.login") }}">{{ site_t('Đăng nhập ngay') }}</a>
        </p>
    </div>
@endsection
