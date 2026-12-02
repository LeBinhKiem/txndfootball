<?php

namespace Modules\Sell\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function rules(Request $request)
    {
        $rules = [
            'name'         => 'required|max:255',
            'number_phone' => 'required|regex:/(0)[0-9]/|not_regex:/[a-z]/|min:10|max:10',
            'address'      => 'required',
            'payment'      => ['required', Rule::in(['Tiền mặt', 'MoMo'])],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required'          => site_t('Yêu cầu nhập dữ liệu'),
            'name.max'               => site_t('Tối đa 255 kí tự'),
            'number_phone.required'  => site_t('Yêu cầu nhập dữ liệu'),
            'number_phone.regex'     => site_t('Sai định dạng số điện thoại Việt Nam. VD: 0835787300'),
            'number_phone.not_regex' => site_t('Sai định dạng số điện thoại Việt Nam. VD: 0835787300'),
            'number_phone.min'       => site_t('Sai định dạng số điện thoại Việt Nam. VD: 0835787300'),
            'number_phone.max'       => site_t('Sai định dạng số điện thoại Việt Nam. VD: 0835787300'),
            'address.required'       => site_t('Yêu cầu nhập dữ liệu'),
            'payment.required'       => site_t('Vui lòng chọn phương thức thanh toán'),
            'payment.in'             => site_t('Phương thức thanh toán không hợp lệ'),
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
