<?php

namespace Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'full_name' => 'required',
            'name' => 'required|unique:users|min:10|not_regex:/\s/|regex:/^[a-zA-Z0-9]+$/u',
            'email' => 'required|email|ends_with:@gmail.com,@email.com|unique:users',
            'password' => 'required|min:8',
        ];


        return $rules;
    }

    public function messages(): array
    {
        return [
            'full_name.required' => site_t('Bạn phải nhập họ tên'),
            'name.required' => site_t('Bạn phải nhập tên tài khoản'),
            'name.not_regex' => site_t('Sai định dạng tên tài khoản! Ví dụ: namdinhfc'),
            'name.regex' => site_t('Sai định dạng tên tài khoản! Ví dụ: namdinhfc'),
            'name.unique' => site_t('Tên tài khoản đã tồn tại'),
            'name.min' => site_t('Tên tài khoản phải lớn hơn 10 kí tự'),
            'email.required' => site_t('Bạn phải nhập Email'),
            'email.email' => site_t('Yêu cầu nhập đúng định dạng @gmail.com, @email.com...'),
            'email.ends_with' => site_t('Yêu cầu nhập đúng định dạng @gmail.com, @email.com...'),
            'email.unique' => site_t('Email đã được sử dụng'),
            'password.required' => site_t('Bạn phải nhập mật khẩu'),
            'password.min' => site_t('Mật khẩu yêu cầu trên 8 kí tự'),
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
