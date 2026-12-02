@php
    $description = trim(($hint ?? '') . ($errors->has($field) ? ' ' . $field . '-error' : ''));
@endphp
<div class="account-field">
    <label for="{{ $field }}">{{ $label }}</label>
    <div class="account-password">
        <input class="account-input" type="password" name="{{ $field }}" id="{{ $field }}"
               autocomplete="{{ $autocomplete }}"
               @if($required ?? true) required @endif
               @if(isset($minlength)) minlength="{{ $minlength }}" @endif
               @error($field) aria-invalid="true" @enderror
               @if($description) aria-describedby="{{ $description }}" @endif>
        <button class="account-password__toggle" type="button" aria-controls="{{ $field }}" aria-pressed="false"
                aria-label="{{ site_t('Hiện mật khẩu') }} ({{ $label }})" data-password-toggle hidden>
            <i class="fa-regular fa-eye" aria-hidden="true"></i>
            <i class="fa-regular fa-eye-slash" aria-hidden="true"></i>
        </button>
    </div>
    @include('base::pages.user.includes.field_error', ['field' => $field])
</div>
