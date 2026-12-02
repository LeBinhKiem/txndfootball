@php
    $kickoff = \Carbon\Carbon::parse($match['date']);
    $homeName = $match['home_team']['name'] ?: ($match['home_team']['short_name'] ?: site_t('Đội chủ nhà'));
    $awayName = $match['away_team']['name'] ?: ($match['away_team']['short_name'] ?: site_t('Đội khách'));
    $competition = $match['league'] ?: $tournamentName;
    $crestSize = $featured ? 78 : 46;
@endphp

<article class="club-match-card{{ $featured ? ' club-match-card--featured' : '' }}" aria-label="{{ site_t(':home gặp :away', ['home' => $homeName, 'away' => $awayName]) }}">
    <header class="club-match-card__header">
        <div class="club-match-card__competition">
            @if($match['league_logo'])
                <img src="{{ $match['league_logo'] }}" alt="" width="24" height="24" loading="lazy" decoding="async">
            @else
                <i class="fa-solid fa-trophy" aria-hidden="true"></i>
            @endif
            <span>{{ $competition }}</span>
            @if($match['round'])
                <span class="club-match-card__round">{{ preg_replace('/^Vòng\s+/u', site_t('Vòng') . ' ', $match['round']) }}</span>
            @endif
        </div>
        <div class="club-match-card__meta">
            <span class="club-match-card__venue">{{ $match['venue'] === 'home' ? site_t('Sân nhà') : site_t('Sân khách') }}</span>
            <span class="club-match-card__status{{ $isResult ? ' club-match-card__status--final' : '' }}">
                {{ $isResult ? site_t('Đã kết thúc') : site_t($match['status_label']) }}
            </span>
        </div>
    </header>

    <div class="club-match-card__body">
        @foreach(['home' => $homeName, 'away' => $awayName] as $side => $teamName)
            <div class="club-match-card__team club-match-card__team--{{ $side }}">
                @if($match[$side . '_team']['logo'])
                    <img class="club-match-card__crest" src="{{ $match[$side . '_team']['logo'] }}" alt=""
                         width="{{ $crestSize }}" height="{{ $crestSize }}" loading="{{ $featured ? 'eager' : 'lazy' }}" decoding="async">
                @else
                    <i class="fa-solid fa-shield club-match-card__crest" aria-hidden="true"></i>
                @endif
                <span>{{ $teamName }}</span>
            </div>
        @endforeach

        <div class="club-match-card__center">
            @if($isResult)
                <span class="club-match-card__score">
                    <span class="visually-hidden">{{ site_t('Tỷ số') }} {{ $match['home_score'] }} – {{ $match['away_score'] }}</span>
                    <span aria-hidden="true">{{ $match['home_score'] }}</span>
                    <span class="club-match-card__score-divider" aria-hidden="true">:</span>
                    <span aria-hidden="true">{{ $match['away_score'] }}</span>
                </span>
                <time datetime="{{ $match['date'] }}">{{ $kickoff->format('d/m/Y') }} · {{ $kickoff->format('H:i') }}</time>
                @if($match['penalty'] !== null)
                    <span class="club-match-card__penalty">{{ site_t('Luân lưu') }} {{ $match['penalty'] }}</span>
                @endif
            @else
                <time datetime="{{ $match['date'] }}">
                    <strong class="club-match-card__kickoff">{{ $kickoff->format('H:i') }}</strong>
                    {{ $kickoff->format('d/m/Y') }}
                </time>
            @endif
        </div>
    </div>

    @if($match['stadium'])
        <footer class="club-match-card__footer">
            <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $match['stadium'] }}</span>
        </footer>
    @endif
</article>
