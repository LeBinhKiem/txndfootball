@extends('base::pages.user.account_layout')

@section('title', site_t('Đổi mật khẩu'))
@section('meta_description', site_t('Cập nhật mật khẩu đăng nhập để bảo vệ tài khoản của bạn.'))
@section('account_icon', 'fa-solid fa-shield-halved')

@section('account_content')
    <section class="account-panel" aria-labelledby="account-password-heading">
        <form action="{{ route('post.user.change_password') }}" method="post" id="form-change-password"
              aria-labelledby="account-password-heading" data-mismatch-message="{{ site_t('Bạn phải nhập đúng mật khẩu mới') }}">
            @csrf
            <div class="account-panel__body account-security">
                <div>
                    <h2 id="account-password-heading">{{ site_t('Mật khẩu đăng nhập') }}</h2>
                    <div class="account-security__fields">
                        @include('base::pages.user.includes.password_field', [
                            'field' => 'old_password',
                            'label' => site_t('Mật khẩu hiện tại'),
                            'autocomplete' => 'current-password',
                        ])
                        @include('base::pages.user.includes.password_field', [
                            'field' => 'new_password',
                            'label' => site_t('Mật khẩu mới'),
                            'autocomplete' => 'new-password',
                            'minlength' => 8,
                            'hint' => 'password-hint',
                        ])
                        @include('base::pages.user.includes.password_field', [
                            'field' => 'new_password_again',
                            'label' => site_t('Nhập lại mật khẩu mới'),
                            'autocomplete' => 'new-password',
                            'minlength' => 8,
                        ])
                    </div>
                </div>
                <div class="account-security__aside">
                    <div class="account-security__icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>{{ site_t('Bảo mật tài khoản') }}</h3>
                    <p id="password-hint">{{ site_t('Dùng ít nhất 8 ký tự và chọn mật khẩu riêng cho tài khoản này.') }}</p>
                    <a href="{{ route('get.auth_user.forget_password') }}">{{ site_t('Quên mật khẩu?') }}</a>
                </div>
            </div>
            <div class="account-panel__actions">
                <button class="account-button account-button--primary" type="submit">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    {{ site_t('Lưu mật khẩu') }}
                </button>
            </div>
        </form>
    </section>
@endsection
