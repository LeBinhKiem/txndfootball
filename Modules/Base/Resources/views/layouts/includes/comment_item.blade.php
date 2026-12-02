@php
    $commentAuthor = $comment->authorName();
    $author = $comment->isByAdmin() ? $comment->adminAuthor : $comment->user;
    $commentAvatar = $comment->deleted_at ? $avatarFallback : (render_url_upload((string) ($author->logo ?? '')) ?: $avatarFallback);
    $ownComment = $canComment && !$comment->deleted_at && \Illuminate\Support\Facades\Gate::forUser($commentUser)->allows('my-comment', $comment);
    $canEditComment = $ownComment && $comment->canEdit();
    $canDeleteComment = $ownComment || ($adminView && $canComment && !$comment->deleted_at);
    $isEditing = $canEditComment && $editTarget === (int) $comment->id;
    $showMention = $parentComment && !$parentComment->deleted_at;
    $sticker = \Modules\Base\Models\Comment::STICKERS[$comment->sticker] ?? null;
@endphp
<article class="article-comment" id="comment-{{ $comment->id }}" tabindex="-1">
    <img class="article-comment__avatar" src="{{ $commentAvatar }}" alt="" loading="lazy"
         width="40" height="40" decoding="async" onerror="this.onerror=null;this.src='{{ $avatarFallback }}';">
    <div class="article-comment__body">
        @if($comment->deleted_at)
            <p class="article-comment__deleted">{{ site_t('Bình luận đã bị xóa.') }}</p>
        @else
            <div class="article-comment__row">
                <div class="article-comment__bubble">
                    <div class="article-comment__author">
                        {{ $commentAuthor }}
                        @if($comment->isByAdmin())
                            <span class="article-comment__admin-badge">{{ site_t('Quản trị viên') }}</span>
                        @endif
                    </div>
                    @if($showMention || $comment->comment !== '')
                        <p class="article-comment__text">
                            @if($showMention)
                                @php($parentName = $parentComment->authorName())
                                <a class="article-comment__reference" href="#comment-{{ $parentComment->id }}"
                                   title="{{ site_t('Trả lời :name', ['name' => $parentName]) }}">{{ $parentName }}</a>
                            @endif
                            @if($comment->comment !== '')
                                <span class="article-comment__message">{{ $comment->comment }}</span>
                            @endif
                        </p>
                    @endif
                    @if($comment->attachment)
                        <a class="article-comment__media" href="{{ route('get.comments.attachment', $comment->id) }}" target="_blank" rel="noopener">
                            <img src="{{ route('get.comments.attachment', $comment->id) }}" alt="{{ site_t('Ảnh đính kèm bình luận') }}" loading="lazy" decoding="async">
                        </a>
                    @elseif($sticker)
                        <div class="article-comment__sticker" role="img" aria-label="{{ site_t($sticker[1]) }}">{{ $sticker[0] }}</div>
                    @endif
                </div>
                @if($canDeleteComment)
                    <details class="article-comment-menu" data-comment-popover>
                        <summary class="article-comment-icon" aria-label="{{ site_t('Tùy chọn bình luận') }}" title="{{ site_t('Tùy chọn bình luận') }}">
                            <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                        </summary>
                        <div class="article-comment-popover article-comment-menu__items">
                            @if($canEditComment)
                                <a href="{{ \Modules\Base\Models\Comment::discussionUrl($item, $adminView, $comment->id, ['edit' => 1]) }}"
                                   data-edit-comment>
                                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>{{ site_t('Sửa') }}
                                </a>
                            @endif
                            <form method="post" action="{{ route($deleteCommentRoute, $comment->id) }}"
                                  data-comment-form="delete-{{ $comment->id }}"
                                  data-confirm="{{ site_t('Bạn có chắc chắn muốn xóa bình luận này?') }}"
                                  data-confirm-action="{{ site_t('Xóa bình luận') }}">
                                @csrf
                                @method('DELETE')
                                <button class="article-comment__delete" type="submit">
                                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>{{ site_t('Xóa bình luận') }}
                                </button>
                            </form>
                        </div>
                    </details>
                @endif
            </div>
            <div class="article-comment__meta">
                @if($comment->created_at)
                    <time datetime="{{ $comment->created_at->toIso8601String() }}" title="{{ $comment->created_at->translatedFormat($commentDateFormat) }}">
                        {{ $comment->created_at->locale($locale)->diffForHumans(['syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}
                    </time>
                @endif
                @include('base::layouts.includes.comment_reactions', [
                    'canComment' => $canReact,
                    'counts' => $reactionCounts->get($comment->id, collect()),
                    'myReaction' => $memberReactions->get($comment->id),
                ])
                @if($canComment)
                    <a class="article-comment-control" href="{{ \Modules\Base\Models\Comment::discussionUrl($item, $adminView, $comment->id, ['reply' => 1]) }}"
                       data-reply-to="{{ $comment->id }}" data-reply-label="{{ site_t('Trả lời :name', ['name' => $commentAuthor]) }}">{{ site_t('Trả lời') }}</a>
                @elseif(!$commentUser)
                    <a class="article-comment-control" href="{{ $loginUrl }}">{{ site_t('Trả lời') }}</a>
                @endif
                @if($comment->updated_at && $comment->created_at && $comment->updated_at->gt($comment->created_at))
                    <span>{{ site_t('Đã chỉnh sửa') }}</span>
                @endif
            </div>
            @if($canEditComment)
                <form class="article-comment-form article-comment-form--edit" action="{{ route($editCommentRoute, $comment->id) }}"
                      method="post" data-comment-form="edit-{{ $comment->id }}" data-edit-form
                      data-edit-seconds="{{ now()->diffInSeconds($comment->editDeadline(), false) }}" @unless($isEditing) hidden @endunless>
                    @csrf
                    @method('PATCH')
                    @include('base::layouts.includes.comment_fields', [
                        'fieldId' => 'edit-' . $comment->id,
                        'fieldLabel' => site_t('Chỉnh sửa bình luận'),
                        'fieldErrors' => $isEditing ? $errors->getBag('commentEdit') : new \Illuminate\Support\MessageBag(),
                        'fieldValue' => $isEditing && $errors->commentEdit->any() ? old('comment') : $comment->comment,
                        'submitLabel' => site_t('Lưu thay đổi'),
                        'submitIcon' => 'fa-check',
                        'allowMedia' => false,
                        'requiresText' => !$comment->attachment && !$sticker,
                    ])
                </form>
            @endif
        @endif
    </div>
</article>
