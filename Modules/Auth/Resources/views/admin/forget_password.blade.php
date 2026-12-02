@extends('auth::admin.layouts.auth_base')

@section('title', 'Khôi phục mật khẩu quản trị')
@section('meta_description', 'Khôi phục mật khẩu quản trị Câu lạc bộ bóng đá Thép Xanh Nam Định.')

@section('content')
    <header class="admin-auth-heading">
        <h1>Khôi phục mật khẩu</h1>
        <p>Nhập email quản trị đã đăng ký để nhận mật khẩu mới.</p>
    </header>

    <form method="post" action="{{ route('post.auth.forget_password') }}" class="auth-form">
        @csrf
        <div class="auth-field form-group {{ has_error($errors, 'email') }}">
            <label for="admin-forgot-email" class="form-label">Email quản trị</label>
            <div class="auth-input">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                <input type="email" id="admin-forgot-email" name="email" class="form-control"
                       value="{{ old_input('email') }}" placeholder="Nhập địa chỉ email"
                       autocomplete="email" inputmode="email" required>
            </div>
            {!! get_error($errors, 'email') !!}
        </div>
        <button type="submit" class="auth-submit">Gửi mật khẩu mới</button>
    </form>

    <p class="auth-switch auth-switch--back">
        <a href="{{ route('get.auth.login') }}">Quay lại đăng nhập</a>
    </p>
@endsection
