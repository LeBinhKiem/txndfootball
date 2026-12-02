<?php

namespace Modules\Products\Http\Requests;

use App\Support\YouTubeVideo;
use Illuminate\Foundation\Http\FormRequest;

class MediaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'youtube' => 'required|string',
            'image' => [$this->routeIs('post.medias.store') ? 'required' : 'nullable', 'file'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Yêu cầu nhập dữ liệu',
            'youtube.*' => 'Vui lòng nhập đường dẫn hoặc mã nhúng video YouTube hợp lệ.',
            'image.required' => 'Vui lòng chọn ảnh cho video.',
            'image.file' => 'Vui lòng chọn tệp ảnh hợp lệ.',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function validationData(): array
    {
        $data = parent::validationData();

        if (is_string($data['youtube'] ?? null)) {
            $data['youtube'] = YouTubeVideo::embedUrl($data['youtube']);
        }

        return $data;
    }
}
