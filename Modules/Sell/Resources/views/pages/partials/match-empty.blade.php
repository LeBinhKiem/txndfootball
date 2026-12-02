<div class="club-matches-empty">
    <i class="{{ $emptyIcon }}" aria-hidden="true"></i>
    <h3>{{ $emptyTitle }}</h3>
    <p>{{ $emptyMessage }}</p>
    @if(!empty($resetUrl))
        <a href="{{ $resetUrl }}">{{ site_t('Xem tất cả trận đấu') }}</a>
    @endif
</div>
