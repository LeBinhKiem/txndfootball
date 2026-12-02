@extends('auth::admin.layouts.auth_base')

@section('title', 'Đăng nhập quản trị')
@section('meta_description', 'Đăng nhập cổng quản trị Câu lạc bộ bóng đá Thép Xanh Nam Định.')

@section('content')
    <header class="admin-auth-heading">
        <h1>Đăng nhập quản trị</h1>
        <p>Sử dụng tài khoản quản trị viên của câu lạc bộ.</p>
    </header>

    <form method="post" action="{{ route('post.auth.login') }}" class="auth-form">
        @csrf
        <div class="auth-field form-group {{ has_error($errors, 'email') }}">
            <label for="admin-email" class="form-label">Email</label>
            <div class="auth-input">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                <input type="email" id="admin-email" name="email" class="form-control"
                       value="{{ old_input('email') }}" placeholder="Nhập email quản trị"
                       autocomplete="username" inputmode="email" required>
            </div>
            {!! get_error($errors, 'email') !!}
        </div>

        <div class="auth-field form-group {{ has_error($errors, 'password') }}">
            <label for="admin-password" class="form-label">Mật khẩu</label>
            <div class="auth-input field-password">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <input type="password" id="admin-password" name="password" class="form-control"
                       placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                <button type="button" class="show-password" data-target="admin-password"
                        aria-label="Hiện mật khẩu" aria-pressed="false" aria-controls="admin-password">
                    <i class="fa-regular icon-not-show fa-eye-slash" aria-hidden="true"></i>
                    <i class="fa-regular icon-show fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            {!! get_error($errors, 'password') !!}
        </div>

        <div class="auth-form__options">
            <label class="auth-check" for="admin-remember">
                <input type="checkbox" name="remember" value="1" id="admin-remember" {{ old_checked('remember', [], 1) }}>
                <span>Ghi nhớ đăng nhập</span>
            </label>
            <a href="{{ route('get.auth.forget_password') }}">Quên mật khẩu?</a>
        </div>

        <button type="submit" class="auth-submit">Đăng nhập</button>
    </form>
@endsection
