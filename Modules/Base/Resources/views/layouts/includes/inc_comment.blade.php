@php
    $commentUser = $adminView ? get_admin() : get_user();
    $canComment = $commentUser && $commentUser->status != 0;
    $canReact = $canComment && !$adminView;
    $avatarFallback = asset('images/avatar-default-small.webp');
    $memberAvatar = render_url_upload((string) ($commentUser->logo ?? '')) ?: $avatarFallback;
    $loginUrl = $adminView ? null : route('get.auth_user.login', ['article' => $item->slug]);
    $storeCommentUrl = route($adminView ? 'admin.comments.store' : 'post.comment.comment', $item->id);
    $editCommentRoute = $adminView ? 'admin.comments.update' : 'patch.comments.update';
    $deleteCommentRoute = $adminView ? 'admin.comments.destroy' : 'delete.comments.destroy';
    $locale = app()->getLocale();
    $commentDateFormat = $locale === 'en' ? 'j M Y, H:i' : 'H:i d/m/Y';
    $replyTarget = filter_var(old('parent_id'), FILTER_VALIDATE_INT) ?: (request()->boolean('reply') ? ($target->id ?? null) : null);
    $editTarget = $target && ($errors->commentEdit->any() || request()->boolean('edit')) ? $target->id : null;
@endphp

<section class="article-comments" id="comments" aria-labelledby="article-comments-title"
         data-comments data-count="{{ $commentCount }}"
         data-request-error="{{ site_t('Không thể cập nhật bình luận. Vui lòng thử lại.') }}"
         data-refresh-error="{{ site_t('Đã lưu thay đổi. Tải lại trang để xem bình luận mới nhất.') }}"
         data-rate-error="{{ site_t('Bạn thao tác quá nhanh. Vui lòng thử lại sau ít phút.') }}"
         data-image-limit="{{ site_t('Ảnh bình luận tối đa 4 MB.') }}"
         data-image-type="{{ site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.') }}">
    <header class="article-comments__header">
        <h2 id="article-comments-title">{{ site_t('Bình luận') }} <span>{{ $commentCount }}</span></h2>
    </header>
    <p class="article-comments__status" data-comments-status role="status" hidden></p>

    @if($canComment)
        <form class="article-comment-form" action="{{ $storeCommentUrl }}" method="post"
              enctype="multipart/form-data" data-comment-form="article-comment">
            @csrf
            @include('base::layouts.includes.comment_fields', [
                'fieldId' => 'article-comment',
                'fieldLabel' => site_t('Viết bình luận…'),
                'fieldErrors' => $errors->getBag('default'),
                'fieldValue' => $errors->getBag('default')->any() ? old('comment') : '',
                'stickerValue' => $errors->getBag('default')->any() ? old('sticker') : '',
                'submitLabel' => site_t('Gửi bình luận'),
                'composerAvatar' => $memberAvatar,
                'allowMedia' => true,
            ])
        </form>
    @else
        <div class="site-inline-notice article-comment-notice" data-notice-type="info" data-nosnippet>
            <i class="fa-regular fa-comment" aria-hidden="true"></i>
            @if($commentUser)
                <span>{{ site_t('Tài khoản hiện không thể gửi bình luận.') }}</span>
            @else
                <a href="{{ $loginUrl }}">{{ site_t('Đăng nhập để có thể bình luận bài viết') }}</a>
            @endif
        </div>
    @endif

    @if($comments->isNotEmpty())
        <ol class="article-comment-list" aria-label="{{ site_t('Bình luận mới nhất') }}">
            @foreach($comments as $thread)
                @php
                    $threadComments = $thread->replies->keyBy('id');
                    $threadComments->put($thread->id, $thread);
                    $activeReply = $threadComments->get($replyTarget);
                    $activeReply = $activeReply && !$activeReply->deleted_at ? $activeReply : null;
                    $defaultReply = $activeReply ?? ($thread->deleted_at ? null : $thread);
                    $replyName = $defaultReply ? $defaultReply->authorName() : site_t('Thành viên');
                    $replyErrors = $activeReply ? $errors->getBag('commentReply') : new \Illuminate\Support\MessageBag();
                    $showReply = $canComment && ($activeReply || (!$thread->deleted_at && $thread->replies->isNotEmpty()));
                @endphp
                <li class="article-comment-thread" data-comment-thread>
                    @include('base::layouts.includes.comment_item', ['comment' => $thread, 'parentComment' => null])
                    <div class="article-comment-branch" @if($thread->replies->isEmpty() && !$showReply) hidden @endif>
                        @if($thread->replies->isNotEmpty())
                            <ol class="article-comment-replies" aria-label="{{ site_t('Phản hồi') }}">
                                @foreach($thread->replies as $reply)
                                    <li>
                                        @include('base::layouts.includes.comment_item', [
                                            'comment' => $reply,
                                            'parentComment' => $threadComments->get($reply->parent_id),
                                        ])
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                        @if($canComment)
                            <form class="article-comment-form article-comment-form--reply"
                                  action="{{ $storeCommentUrl }}" method="post"
                                  enctype="multipart/form-data" data-comment-form="reply-{{ $thread->id }}"
                                  data-reply-form @unless($showReply) hidden @endunless>
                                @csrf
                                <input type="hidden" name="parent_id" value="{{ $defaultReply->id ?? '' }}">
                                @include('base::layouts.includes.comment_fields', [
                                    'fieldId' => 'reply-' . $thread->id,
                                    'fieldLabel' => site_t('Trả lời :name', ['name' => $replyName]),
                                    'fieldErrors' => $replyErrors,
                                    'fieldValue' => $replyErrors->any() ? old('comment') : '',
                                    'stickerValue' => $replyErrors->any() ? old('sticker') : '',
                                    'submitLabel' => site_t('Gửi phản hồi'),
                                    'composerAvatar' => $memberAvatar,
                                    'allowMedia' => true,
                                ])
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        @if($comments->hasPages())
            {{ $comments->links() }}
        @endif
    @else
        <p class="article-comments__empty">{{ site_t('Chưa có bình luận nào về bài đăng này.') }}</p>
    @endif
</section>
