@php($venueLabels = ['all' => site_t('Tất cả'), 'home' => site_t('Sân nhà'), 'away' => site_t('Sân khách')])

<nav class="club-matches-venues" aria-label="{{ site_t('Lọc theo sân đấu') }}">
    @foreach($venueLabels as $value => $label)
        @php($query = $value === 'all' ? $filterQuery : array_merge($filterQuery, ['venue' => $value]))
        <a href="{{ route($filterRoute, $query) }}"
            @if(($venue ?? 'all') === $value) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
</nav>
