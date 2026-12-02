@extends('auth::user.layouts.auth_base')

@section("title", site_t('Quên mật khẩu'))

@section('content')
    <div class="auth-form-wrap auth-form-wrap--forgot">
        <div class="auth-heading">
            <span class="auth-heading__eyebrow">{{ site_t('Khôi phục tài khoản') }}</span>
            <h2>{{ site_t('Lấy lại mật khẩu') }}</h2>
            <p>{{ site_t('Nhập email đã đăng ký. Mật khẩu mới sẽ được gửi đến hộp thư của bạn.') }}</p>
        </div>

        <div class="auth-notice">
            <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
            <p><strong>{{ site_t('Bảo mật tài khoản') }}</strong>{{ site_t('Chúng tôi chỉ sử dụng email để xác minh và gửi thông tin khôi phục.') }}</p>
        </div>

        <form method="post" action="{{ route("post.auth_user.forget_password") }}" class="auth-form">
            @csrf
            <div class="auth-field form-group {{ has_error($errors, "email") }}">
                <label for="forgot-email" class="form-label">{{ site_t('Email đăng ký') }} <span>*</span></label>
                <div class="auth-input">
                    <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                    <input type="email" id="forgot-email" class="form-control" name="email"
                           value="{{ old_input("email") }}" placeholder="{{ site_t('Nhập địa chỉ email') }}"
                           autocomplete="email" autofocus required>
                </div>
                {!! get_error($errors, "email") !!}
            </div>

            <button type="submit" class="auth-submit">
                <span>{{ site_t('Gửi mật khẩu mới') }}</span>
                <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>

        <p class="auth-switch auth-switch--back">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <a href="{{ route("get.auth_user.login") }}">{{ site_t('Quay lại đăng nhập') }}</a>
        </p>
    </div>
@endsection
