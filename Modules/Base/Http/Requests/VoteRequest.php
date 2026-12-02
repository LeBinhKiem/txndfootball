<?php

namespace Modules\Base\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Products\Models\Products;

class VoteRequest extends FormRequest
{
    public function rules(): array
    {
        return static::targetRules() + [
            'star' => ['required', 'integer', 'between:1,5'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public static function targetRules(): array
    {
        return [
            'model' => ['required', 'string', Rule::in([class_basename(Products::class)])],
            'model_id' => ['required', 'integer', 'min:1'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

