@php
    $notificationText = ($adminNotifications ?? false) ? static fn ($line) => $line : static fn ($line) => site_t($line);
    $notificationKinds = [
        'success' => [$notificationText('Thành công'), 'fa-check'],
        'warning' => [$notificationText('Cảnh báo'), 'fa-triangle-exclamation'],
        'error' => [$notificationText('Lỗi'), 'fa-circle-exclamation'],
        'info' => [$notificationText('Thông báo'), 'fa-info'],
    ];
    $notificationClose = $notificationText('Đóng thông báo');
    $notificationBatch = app('flasher')->render([], 'array', ['envelopes_only' => true]);
@endphp

<div class="site-notifications" data-notifications data-nosnippet>
    @foreach($notificationBatch['envelopes'] as $envelope)
        @php
            $notice = $envelope['notification'];
            $notificationType = isset($notificationKinds[$notice['type']]) ? $notice['type'] : 'info';
            [$defaultTitle, $notificationIcon] = $notificationKinds[$notificationType];
            $notificationTitle = trim((string) $notice['title']) ?: $defaultTitle;
            $notificationMessage = trim((string) $notice['message']);
        @endphp
        @include('base::layouts.includes.notification-card')
    @endforeach
    <div class="site-notification-sr" role="status" aria-atomic="true" data-notification-status></div>
    <div class="site-notification-sr" role="alert" aria-atomic="true" data-notification-alert></div>
    <template data-notification-template>
        @include('base::layouts.includes.notification-card', [
            'notificationType' => 'info', 'notificationIcon' => '', 'notificationTitle' => '', 'notificationMessage' => '',
        ])
    </template>
    <script type="application/json" data-notification-kinds>@json($notificationKinds)</script>
</div>

<dialog class="site-confirm" aria-labelledby="site-confirm-title" aria-describedby="site-confirm-message" data-notification-dialog>
    <div class="site-confirm__content" data-nosnippet>
        <span class="site-confirm__icon" aria-hidden="true"><i class="fa-solid fa-triangle-exclamation"></i></span>
        <div>
            <h2 id="site-confirm-title">{{ $notificationText('Xác nhận thao tác') }}</h2>
            <p id="site-confirm-message"></p>
        </div>
        <form method="dialog" class="site-confirm__actions">
            <button class="site-confirm__cancel" type="submit" value="cancel" autofocus>{{ $notificationText('Quay lại') }}</button>
            <button class="site-confirm__submit" type="submit" value="confirm" data-notification-confirm
                    data-default-action="{{ $notificationText('Tiếp tục') }}">{{ $notificationText('Tiếp tục') }}</button>
        </form>
    </div>
</dialog>
<script src="{{ asset('js/site-notifications.js') }}?v={{ filemtime(public_path('js/site-notifications.js')) }}"></script>
