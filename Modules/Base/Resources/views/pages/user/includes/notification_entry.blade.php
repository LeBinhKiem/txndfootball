@php
    $notificationTypes = [
        \Modules\Base\Models\Comment::class => ['reply', 'fa-reply', 'Phản hồi bình luận'],
        \Modules\Products\Models\BLogs::class => ['article', 'fa-newspaper', 'Bài viết mới'],
        \Modules\Products\Models\Media::class => ['video', 'fa-video', 'Video mới'],
        \Modules\Products\Models\Products::class => ['product', 'fa-bag-shopping', 'Sản phẩm mới'],
    ];
    $notificationDate = app()->getLocale() === 'en' ? 'j M Y, H:i' : 'H:i d/m/Y';
    [$kind, $icon, $typeLabel] = $notificationTypes[$notification->subject_type];
    $subject = $notification->subject;
    $isUnread = !$readIds->has($notification->id);
    $heading = $subject->title ?? $subject->name;
    if ($kind === 'reply') {
        $heading = site_t(':name đã trả lời bình luận của bạn', [
            'name' => $subject->authorName(),
        ]);
    }
@endphp
<form class="member-notification-item" action="{{ route('post.user.notifications.open', $notification->id) }}" method="post">
    @csrf
    <button class="member-inbox__entry {{ $isUnread ? 'member-inbox__entry--unread' : '' }}" type="submit">
        <span class="member-inbox__icon member-inbox__icon--{{ $kind }}" aria-hidden="true">
            <i class="fa-solid {{ $icon }}"></i>
        </span>
        <span class="member-inbox__copy">
            <span class="member-inbox__type">{{ site_t($typeLabel) }}</span>
            <strong @isset($entryTitleId) id="{{ $entryTitleId }}" @endisset>{{ $heading }}</strong>
            @if($kind === 'reply' && $subject->blog)
                <span>{{ $subject->blog->title }}</span>
            @endif
        </span>
        <span class="member-inbox__meta">
            @if($isUnread)
                <span class="member-inbox__status">{{ site_t('Chưa đọc') }}</span>
            @endif
            <time datetime="{{ $notification->created_at->toIso8601String() }}">
                {{ $notification->created_at->translatedFormat($notificationDate) }}
            </time>
        </span>
    </button>
</form>
