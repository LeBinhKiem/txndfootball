<div class="site-toast" data-notice-type="{{ $notificationType }}">
    <span class="site-toast__icon" aria-hidden="true"><i class="fa-solid {{ $notificationIcon }}"></i></span>
    <div class="site-toast__copy">
        <strong class="site-toast__title">{{ $notificationTitle }}</strong>
        <p class="site-toast__message">{{ $notificationMessage }}</p>
    </div>
    <button class="site-toast__close" type="button" aria-label="{{ $notificationClose }}" data-notification-close hidden>
        <span aria-hidden="true">×</span>
    </button>
</div>
