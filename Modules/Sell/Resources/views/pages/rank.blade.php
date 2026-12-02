@extends('sell::layouts.matches')

@php
    $tournament = $rankData['tournament'];
    $seasonLabel = $tournament['label'];
    $standings = $rankData['standings'];
    $matchHeading = site_t('Bảng xếp hạng V.League 1');
    $matchIntro = site_t('Theo dõi vị trí của Thép Xanh Nam Định và các đội bóng tại V.League 1.');
    $matchPageTitle = $matchHeading . ($seasonLabel ? ' ' . $seasonLabel : '');
    $matchDescription = site_t('Bảng xếp hạng V.League 1 mùa :season. Xem vị trí, điểm số, hiệu số và phong độ của Thép Xanh Nam Định cùng các đội bóng.', ['season' => $seasonLabel]);
    $matchCanonical = route('get.match.rank', $selectedSeasonId === $defaultSeasonId ? [] : ['season' => $selectedSeasonId]);
    $matchSource = $rankData['source'];
    $pickerOptions = [];
    foreach ($seasons as $season) {
        $pickerOptions[] = [
            'url' => route('get.match.rank', $season['id'] === $defaultSeasonId ? [] : ['season' => $season['id']]),
            'label' => $season['label'] ?: ($season['nameShort'] ?: $season['name']),
            'selected' => $season['id'] === $selectedSeasonId,
        ];
    }
    $statistics = [
        'played' => [site_t('Trận'), site_t('Số trận đã đấu')],
        'won' => [site_t('T'), site_t('Thắng')],
        'drawn' => [site_t('H'), site_t('Hòa')],
        'lost' => [site_t('B'), site_t('Thua')],
        'goalsFor' => [site_t('BT'), site_t('Bàn thắng')],
        'goalsAgainst' => [site_t('BB'), site_t('Bàn bại')],
        'goalDifference' => [site_t('HS'), site_t('Hiệu số bàn thắng bại')],
    ];
    $formLabels = ['T' => site_t('Thắng'), 'H' => site_t('Hòa'), 'B' => site_t('Thua')];
    $formCodes = ['W' => 'T', 'D' => 'H', 'L' => 'B'];
@endphp

@section('match_content')
    <section aria-labelledby="rank-list-title">
        <div class="club-matches-toolbar">
            <div class="club-standings-competition">
                @if($tournament['logo'])
                    <img src="{{ $tournament['logo'] }}" alt="" width="56" height="52" decoding="async">
                @endif
                <div>
                    <h2 id="rank-list-title">{{ $tournament['name'] ?: 'V.League 1' }}</h2>
                    @if($seasonLabel)<p>{{ site_t('Mùa giải') }} {{ $seasonLabel }}</p>@endif
                </div>
            </div>
            @include('sell::pages.partials.match-option-filter', [
                'pickerLabel' => site_t('Mùa giải'),
                'pickerValue' => $seasonLabel ?: site_t('Chọn mùa giải'),
            ])
        </div>

        @if($standings)
            <p class="club-standings-hint"><i class="fa-solid fa-arrows-left-right" aria-hidden="true"></i> {{ site_t('Cuộn ngang để xem thêm chỉ số') }}</p>
            <div class="club-standings-scroll" role="region" tabindex="0" aria-labelledby="rank-list-title">
                <table class="club-standings-table">
                    <caption class="visually-hidden">{{ site_t('Bảng xếp hạng') }} {{ $tournament['name'] ?: 'V.League 1' }}</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="club-standings-table__rank"><abbr title="{{ site_t('Thứ hạng') }}">{{ site_t('Hạng') }}</abbr></th>
                            <th scope="col" class="club-standings-table__team">{{ site_t('Câu lạc bộ') }}</th>
                            <th scope="col" class="club-standings-table__points">{{ site_t('Điểm') }}</th>
                            @foreach($statistics as [$shortLabel, $fullLabel])
                                <th scope="col"><abbr title="{{ $fullLabel }}">{{ $shortLabel }}</abbr></th>
                            @endforeach
                            <th scope="col">{{ site_t('Phong độ') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($standings as $row)
                            @php
                                $isClub = $row['team']['id'] === \Modules\Sell\Services\FstatsSchedule::CLUB_ID;
                                $teamName = $row['team']['name'] ?: $row['team']['shortName'];
                            @endphp
                            <tr @if($isClub) class="club-standings-table__club" @endif>
                                <td class="club-standings-table__rank"><span>{{ $row['rank'] }}</span></td>
                                <th scope="row" class="club-standings-table__team">
                                    <span class="club-standings-table__identity">
                                        @if($row['team']['logo'])
                                            <img src="{{ $row['team']['logo'] }}" alt="" width="30" height="30" loading="lazy" decoding="async">
                                        @endif
                                        <span>{{ $teamName }}</span>
                                    </span>
                                </th>
                                <td class="club-standings-table__points">{{ $row['points'] }}</td>
                                @foreach($statistics as $key => $label)
                                    <td>{{ $key === 'goalDifference' && $row[$key] > 0 ? '+' : '' }}{{ $row[$key] }}</td>
                                @endforeach
                                <td>
                                    <span class="club-standings-form">
                                        @forelse($row['form'] as $result)
                                            @php
                                                $code = strtoupper((string) $result);
                                                $code = $formCodes[$code] ?? $code;
                                                $label = $formLabels[$code] ?? null;
                                            @endphp
                                            <span class="club-standings-form__item{{ $label ? ' club-standings-form__item--' . strtolower($code) : '' }}" title="{{ $label ?? site_t('Chưa có kết quả') }}">
                                                <span class="visually-hidden">{{ $label ?? site_t('Chưa có kết quả') }}</span>
                                                <span aria-hidden="true">{{ $label ? site_t($code) : '–' }}</span>
                                            </span>
                                        @empty
                                            <span aria-label="{{ site_t('Chưa có dữ liệu phong độ') }}">–</span>
                                        @endforelse
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            @include('sell::pages.partials.match-empty', [
                'emptyIcon' => 'fa-solid fa-ranking-star',
                'emptyTitle' => site_t('Chưa có bảng xếp hạng'),
                'emptyMessage' => site_t('Hãy chọn mùa giải khác hoặc quay lại sau để xem bảng xếp hạng.'),
            ])
        @endif
    </section>
@endsection
