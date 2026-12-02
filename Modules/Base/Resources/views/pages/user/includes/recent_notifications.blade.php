@if($notifications->isNotEmpty())
    <ul class="site-member-notification-list">
        @foreach($notifications as $notification)
            @continue(!$notification->subject)
            <li>@include('base::pages.user.includes.notification_entry')</li>
        @endforeach
    </ul>
@else
    <p class="site-member-notification-message">{{ site_t('Bạn chưa có thông báo nào.') }}</p>
@endif
