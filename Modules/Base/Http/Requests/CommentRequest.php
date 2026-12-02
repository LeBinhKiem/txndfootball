<?php

namespace Modules\Base\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Base\Models\Comment;
use Modules\Products\Models\BLogs;

class CommentRequest extends FormRequest
{
    public function rules(): array
    {
        $editing = $this->route('id');

        return [
            'comment' => $editing ? ['nullable', 'string', 'max:1000']
                : ['required_without_all:attachment,sticker', 'nullable', 'string', 'max:1000'],
            'parent_id' => $editing ? ['exclude'] : ['nullable', 'integer', 'min:1'],
            'attachment' => $editing ? ['exclude']
                : ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096', 'dimensions:max_width=4096,max_height=4096'],
            'sticker' => $editing ? ['exclude'] : ['nullable', 'prohibits:attachment', Rule::in(array_keys(Comment::STICKERS))],
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => site_t('Vui lòng nhập nội dung bình luận.'),
            'comment.required_without_all' => site_t('Vui lòng nhập nội dung bình luận.'),
            'comment.string' => site_t('Nội dung bình luận phải là văn bản.'),
            'comment.max' => site_t('Bình luận tối đa :max ký tự.'),
            'parent_id.integer' => site_t('Bình luận được trả lời không hợp lệ.'),
            'parent_id.min' => site_t('Bình luận được trả lời không hợp lệ.'),
            'attachment.file' => site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.'),
            'attachment.image' => site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.'),
            'attachment.mimes' => site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.'),
            'attachment.max' => site_t('Ảnh bình luận tối đa 4 MB.'),
            'attachment.uploaded' => site_t('Không thể tải ảnh lên. Ảnh bình luận tối đa 4 MB.'),
            'attachment.dimensions' => site_t('Chiều rộng và chiều cao của ảnh tối đa 4096 pixel.'),
            'sticker.in' => site_t('Chọn một sticker hợp lệ.'),
            'sticker.prohibits' => site_t('Mỗi bình luận có thể đính kèm một ảnh hoặc một sticker.'),
        ];
    }
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->route('id')) {
            $this->errorBag = 'commentEdit';
        } elseif ($this->filled('parent_id')) {
            $this->errorBag = 'commentReply';
        }
    }

    protected function getRedirectUrl()
    {
        return $this->validationRedirect();
    }

    public function validationRedirect(): string
    {
        $adminView = $this->routeIs('admin.comments.*');
        if ($id = $this->route('id')) {
            $comment = Comment::visible()->with('blog:id,slug')
                ->whereHas('blog', static fn ($query) => $query->published())->findOrFail($id);

            return Comment::discussionUrl($comment->blog, $adminView, $comment->id);
        }

        $article = BLogs::published()->findOrFail($this->route('blog_id'), ['id', 'slug']);
        if ($id = filter_var($this->input('parent_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            return Comment::discussionUrl($article, $adminView, $id);
        }

        return Comment::discussionUrl($article, $adminView);
    }
}

