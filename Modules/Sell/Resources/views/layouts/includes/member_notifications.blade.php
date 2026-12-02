<details class="site-member-notifications" data-member-notifications
         data-unread-url="{{ route('get.user.notifications.unread') }}"
         data-recent-url="{{ route('get.user.notifications.recent') }}"
         data-unread-label="{{ site_t(':count thông báo chưa đọc') }}"
         data-load-error="{{ site_t('Không tải được thông báo. Vui lòng thử lại.') }}">
    <summary class="site-action site-member-bell {{ site_route_is('get.user.notifications') ? 'is-active' : '' }}"
             aria-label="{{ site_t('Thông báo tài khoản') }}" aria-controls="site-member-notification-panel">
        <i class="fa-regular fa-bell" aria-hidden="true"></i>
        <span class="site-member-bell__count" aria-hidden="true" hidden></span>
    </summary>
    <section class="site-member-notification-panel" id="site-member-notification-panel"
             aria-labelledby="site-member-notification-title" data-nosnippet>
        <header>
            <h2 id="site-member-notification-title">{{ site_t('Thông báo tài khoản') }}</h2>
        </header>
        <div class="site-member-notification-panel__body" data-member-notification-body>
            <p class="site-member-notification-message" role="status" data-member-notification-loading hidden>
                {{ site_t('Đang tải thông báo…') }}
            </p>
            <div data-member-notification-results></div>
        </div>
        <a class="site-member-notification-panel__all" href="{{ route('get.user.notifications') }}">
            {{ site_t('Xem tất cả thông báo') }}
        </a>
    </section>
</details>
