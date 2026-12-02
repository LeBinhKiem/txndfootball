@extends('sell::layouts.master')

@section('title', site_t('Thông báo tài khoản'))
@section('meta_description', site_t('Xem phản hồi bình luận và nội dung mới từ câu lạc bộ.'))

@section('content')
    <section class="member-inbox" aria-labelledby="member-inbox-title" data-member-inbox data-nosnippet>
        <div class="container member-inbox__container">
            <header class="member-inbox__header">
                <span class="member-inbox__symbol" aria-hidden="true"><i class="fa-regular fa-bell"></i></span>
                <div>
                    <h1 id="member-inbox-title">{{ site_t('Thông báo tài khoản') }}</h1>
                    <p>{{ site_t(':count thông báo chưa đọc', ['count' => $unread]) }}</p>
                </div>
                @if($unread)
                    <form method="post" action="{{ route('post.user.notifications.read_all') }}">
                        @csrf
                        @if($filter !== 'all')
                            <input type="hidden" name="filter" value="{{ $filter }}">
                        @endif
                        <button class="member-inbox__read-all" type="submit">
                            <i class="fa-solid fa-check-double" aria-hidden="true"></i>{{ site_t('Đánh dấu tất cả đã đọc') }}
                        </button>
                    </form>
                @endif
            </header>

            <nav class="member-inbox__filters" aria-label="{{ site_t('Lọc thông báo') }}">
                @foreach(['all' => 'Tất cả', 'unread' => 'Chưa đọc', 'read' => 'Đã đọc'] as $key => $label)
                    <a href="{{ route('get.user.notifications', $key === 'all' ? [] : ['filter' => $key]) }}"
                       @if($filter === $key) aria-current="page" @endif>{{ site_t($label) }}</a>
                @endforeach
            </nav>

            @if($notifications->isNotEmpty())
                <form class="member-inbox__tools" id="member-inbox-manage" method="post"
                      action="{{ route('post.user.notifications.manage') }}">
                    @csrf
                    @if($filter !== 'all')
                        <input type="hidden" name="filter" value="{{ $filter }}">
                    @endif
                    @if($notifications->currentPage() > 1)
                        <input type="hidden" name="page" value="{{ $notifications->currentPage() }}">
                    @endif
                    <div class="member-inbox__selection">
                        <label class="member-inbox__check-all" data-inbox-select-all-control hidden>
                            <input type="checkbox" data-inbox-select-all>
                            {{ site_t('Chọn cả trang') }}
                        </label>
                        <span class="member-inbox__selected" data-inbox-selection
                              data-label="{{ site_t('Đã chọn :count') }}" aria-live="polite" hidden></span>
                        <span class="visually-hidden" id="member-inbox-select-label">{{ site_t('Chọn thông báo') }}</span>
                    </div>
                    <div class="member-inbox__commands">
                        <button type="submit" name="action" value="read" data-inbox-command>
                            <i class="fa-regular fa-envelope-open" aria-hidden="true"></i>{{ site_t('Đánh dấu đã đọc') }}
                        </button>
                        <button type="submit" name="action" value="unread" data-inbox-command>
                            <i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ site_t('Đánh dấu chưa đọc') }}
                        </button>
                        <button class="member-inbox__delete" type="submit" name="action" value="delete" data-inbox-command
                                data-confirm="{{ site_t('Xóa các thông báo đã chọn khỏi tài khoản của bạn?') }}"
                                data-confirm-action="{{ site_t('Xóa thông báo') }}">
                            <i class="fa-regular fa-trash-can" aria-hidden="true"></i>{{ site_t('Xóa') }}
                        </button>
                    </div>
                </form>
                @if($errors->has('ids') || $errors->has('ids.*'))
                    <p class="member-inbox__error" role="alert">{{ $errors->first('ids') ?: $errors->first('ids.*') }}</p>
                @endif
            @endif

            <ul class="member-inbox__list">
                @forelse($notifications as $notification)
                    @continue(!$notification->subject)
                    @php($entryTitleId = 'member-inbox-entry-' . $notification->id)
                    <li class="member-inbox__item">
                        <div class="member-inbox__item-check">
                            <input type="checkbox" name="ids[]" value="{{ $notification->id }}" form="member-inbox-manage"
                                   data-inbox-item aria-labelledby="member-inbox-select-label {{ $entryTitleId }}">
                        </div>
                        @include('base::pages.user.includes.notification_entry', ['entryTitleId' => $entryTitleId])
                    </li>
                @empty
                    <li class="member-inbox__empty">
                        <i class="fa-regular fa-bell-slash" aria-hidden="true"></i>
                        <p>{{ site_t($filter === 'all' ? 'Bạn chưa có thông báo nào.' : 'Không có thông báo trong mục này.') }}</p>
                    </li>
                @endforelse
            </ul>

            @if($notifications->hasPages())
                {{ $notifications->links() }}
            @endif
        </div>
    </section>
@endsection
