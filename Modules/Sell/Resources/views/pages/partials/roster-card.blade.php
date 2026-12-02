@php
    $birthDate = !empty($item->birth_day) && strtotime($item->birth_day)
        ? date('Y-m-d', strtotime($item->birth_day))
        : null;
@endphp

<article class="club-roster-card {{ $isPlayer ? 'club-roster-card--player' : 'club-roster-card--coach' }}">
    <div class="club-roster-card__portrait">
        <img src="{{ !empty($item->avatar) ? render_url_upload($item->avatar) : asset('images/avatar-default.png') }}"
             alt="{{ $item->name }} · {{ site_t($item->position ?? '') }}"
             width="360" height="450" loading="lazy" decoding="async"
             onerror="this.onerror=null;this.src='{{ asset('images/avatar-default.png') }}';">
        @if($isPlayer)
            <span class="club-roster-card__number" aria-label="{{ site_t('Số áo :number', ['number' => $item->shirt_number]) }}">{{ $item->shirt_number }}</span>
        @endif
    </div>
    <div class="club-roster-card__body">
        <span class="club-roster-card__role">{{ site_t($item->position ?? '') }}</span>
        @if($isPlayer)
            <h4>{{ $item->name }}</h4>
        @else
            <h3>{{ $item->name }}</h3>
        @endif
        <dl>
            @if($birthDate)
                <div>
                    <dt>{{ site_t('Ngày sinh') }}</dt>
                    <dd><time datetime="{{ $birthDate }}">{{ date('d/m/Y', strtotime($item->birth_day)) }}</time></dd>
                </div>
            @endif
            @if($isPlayer && !empty($item->height))
                <div>
                    <dt>{{ site_t('Chiều cao') }}</dt>
                    <dd>{{ $item->height }} cm</dd>
                </div>
            @endif
            @if($isPlayer && !empty($item->weight))
                <div>
                    <dt>{{ site_t('Cân nặng') }}</dt>
                    <dd>{{ $item->weight }} kg</dd>
                </div>
            @endif
            @if(!empty($item->address))
                <div>
                    <dt>{{ site_t('Quê quán') }}</dt>
                    <dd>{{ $item->address }}</dd>
                </div>
            @endif
        </dl>
    </div>
</article>
