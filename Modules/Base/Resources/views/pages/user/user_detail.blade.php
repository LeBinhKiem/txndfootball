@extends('base::pages.user.account_layout')

@section('title', site_t('Hồ sơ cá nhân'))
@section('meta_description', site_t('Quản lý ảnh đại diện, email và thông tin liên hệ của bạn.'))
@section('account_icon', 'fa-solid fa-user')

@section('account_content')
    @php
        $avatarFallback = asset('images/avatar-default-small.webp');
        $avatar = $user->logo ? render_url_upload($user->logo) : $avatarFallback;
    @endphp
    <section class="account-panel" aria-labelledby="account-profile-heading">
        <form action="{{ route('get.user.update_user') }}" method="post" enctype="multipart/form-data"
              aria-labelledby="account-profile-heading" data-account-profile data-saved-email="{{ $user->email }}">
            @csrf
            <div class="account-profile">
                <img class="account-profile__avatar" src="{{ $avatar }}" alt="" width="88" height="88"
                     data-avatar-preview data-avatar-fallback="{{ $avatarFallback }}">
                <div class="account-profile__identity">
                    <p class="account-profile__name">{{ $user->full_name }}</p>
                    <p class="account-profile__username">{{ '@' . $user->name }}</p>
                </div>
                <div class="account-profile__upload">
                    <input class="visually-hidden account-profile__file" type="file" id="logo" name="logo"
                           accept="image/jpeg,image/png,image/gif,image/webp" data-avatar-input
                           aria-describedby="logo-hint{{ $errors->has('logo') ? ' logo-error' : '' }}"
                           @error('logo') aria-invalid="true" @enderror>
                    <label class="account-button account-button--secondary" for="logo">
                        <i class="fa-solid fa-camera" aria-hidden="true"></i>
                        {{ site_t('Đổi ảnh đại diện') }}
                    </label>
                    <p class="account-field__hint" id="logo-hint">{{ site_t('JPG, PNG, GIF hoặc WebP · Tối đa 2 MB') }}</p>
                    <p class="account-field__hint" data-avatar-filename aria-live="polite" hidden></p>
                    @include('base::pages.user.includes.field_error', ['field' => 'logo'])
                </div>
            </div>

            <div class="account-panel__body">
                <h2 id="account-profile-heading">{{ site_t('Thông tin cá nhân') }}</h2>
                <div class="account-form-grid">
                    <div class="account-field">
                        <label for="full_name">{{ site_t('Tên đầy đủ') }}</label>
                        <input class="account-input" type="text" id="full_name" name="full_name" autocomplete="name"
                               value="{{ old('full_name', $user->full_name) }}" maxlength="255" required
                               @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror>
                        @include('base::pages.user.includes.field_error', ['field' => 'full_name'])
                    </div>
                    <div class="account-field">
                        <label for="email">{{ site_t('Địa chỉ email') }}</label>
                        <input class="account-input" type="email" id="email" name="email" autocomplete="email"
                               value="{{ old('email', $user->email) }}" maxlength="255" required
                               aria-describedby="email-hint{{ $errors->has('email') ? ' email-error' : '' }}"
                               @error('email') aria-invalid="true" @enderror>
                        <p class="account-field__hint" id="email-hint">{{ site_t('Email dùng để khôi phục mật khẩu.') }}</p>
                        @include('base::pages.user.includes.field_error', ['field' => 'email'])
                    </div>
                    <div class="account-field">
                        <label for="number_phone">{{ site_t('Số điện thoại') }}</label>
                        <input class="account-input" type="tel" id="number_phone" name="number_phone" autocomplete="tel"
                               value="{{ old('number_phone', $user->number_phone) }}" maxlength="255"
                               @error('number_phone') aria-invalid="true" aria-describedby="number_phone-error" @enderror>
                        @include('base::pages.user.includes.field_error', ['field' => 'number_phone'])
                    </div>
                    <div class="account-field">
                        <label for="short_desc">{{ site_t('Địa chỉ') }}</label>
                        <textarea class="account-input" name="short_desc" id="short_desc" autocomplete="street-address"
                                  rows="2" maxlength="255"
                                  @error('short_desc') aria-invalid="true" aria-describedby="short_desc-error" @enderror>{{ old('short_desc', $user->short_desc) }}</textarea>
                        @include('base::pages.user.includes.field_error', ['field' => 'short_desc'])
                    </div>
                    <div class="account-form-grid__wide" data-email-confirmation>
                        @include('base::pages.user.includes.password_field', [
                            'field' => 'current_password',
                            'label' => site_t('Mật khẩu hiện tại'),
                            'autocomplete' => 'current-password',
                            'hint' => 'current-password-hint',
                            'required' => false,
                        ])
                        <p class="account-field__hint" id="current-password-hint">
                            {{ site_t('Chỉ cần nhập mật khẩu hiện tại khi bạn thay đổi email.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="account-panel__actions">
                <button class="account-button account-button--primary" type="submit">
                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                    {{ site_t('Lưu thay đổi') }}
                </button>
            </div>
        </form>
    </section>
@endsection
