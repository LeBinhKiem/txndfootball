@extends('sell::layouts.matches')

@php
    $resultQuery = $selectedTournament !== null ? ['tournament' => $selectedTournament] : [];
    $filterQuery = $venue ? array_merge($resultQuery, ['venue' => $venue]) : $resultQuery;
    $resultUrl = static function (int $page = 1) use ($filterQuery) {
        return route('get.match.result', $page > 1 ? array_merge($filterQuery, ['page' => $page]) : $filterQuery);
    };
    $pickerOptions = [[
        'url' => route('get.match.result', $venue ? ['venue' => $venue] : []),
        'label' => site_t('Tất cả giải đấu'),
        'selected' => $selectedTournament === null,
    ]];
    $tournamentLabel = site_t('Tất cả giải đấu');
    foreach ($resultData['tournaments'] as $tournament) {
        $selected = $selectedTournament === $tournament['id'];
        if ($selected) {
            $tournamentLabel = $tournament['name'];
        }
        $query = ['tournament' => $tournament['id']];
        if ($venue) {
            $query['venue'] = $venue;
        }
        $pickerOptions[] = ['url' => route('get.match.result', $query), 'label' => $tournament['name'], 'selected' => $selected];
    }

    $page = $results->currentPage();
    $matchHeading = site_t('Kết quả trận đấu');
    $matchIntro = site_t('Xem tỷ số và kết quả các trận đã đấu của Thép Xanh Nam Định FC.');
    $matchPageTitle = $matchHeading . ($selectedTournament !== null ? ' ' . $tournamentLabel : '');
    $matchPageTitle .= $page > 1 ? ' – ' . site_t('Trang :number', ['number' => $page]) : '';
    $matchDescription = $selectedTournament !== null
        ? site_t('Kết quả Thép Xanh Nam Định tại :competition. Xem tỷ số, đối thủ và sân vận động của từng trận.', ['competition' => $tournamentLabel])
        : site_t('Tra cứu kết quả bóng đá Thép Xanh Nam Định. Xem tỷ số, đối thủ và sân vận động theo giải đấu và mùa giải.');
    $matchCanonical = $resultUrl($page);
    $matchNoIndex = $venue !== null;
    $matchSource = $resultData['source'];
@endphp

@section('match_content')
    <section aria-labelledby="result-list-title">
        <div class="club-matches-toolbar">
            <div>
                <h2 id="result-list-title">{{ site_t('Các trận đã đấu') }}</h2>
                @if($resultData['available'])
                    <p>{{ $results->total() }} {{ site_t('trận') }}</p>
                @endif
            </div>
            <div class="club-matches-filters">
                @include('sell::pages.partials.match-option-filter', [
                    'pickerLabel' => site_t('Giải đấu'),
                    'pickerValue' => $tournamentLabel,
                ])
                @if($resultData['matches'])
                    @include('sell::pages.partials.match-venue-filter', [
                        'filterRoute' => 'get.match.result',
                        'filterQuery' => $resultQuery,
                    ])
                @endif
            </div>
        </div>

        @if($results->isNotEmpty())
            <ol class="club-matches-list" start="{{ $results->firstItem() }}">
                @foreach($results as $match)
                    <li>
                        @include('sell::pages.partials.match-card', [
                            'isResult' => true,
                            'featured' => $page === 1 && $loop->first,
                            'tournamentName' => $resultData['tournament']['name'],
                        ])
                    </li>
                @endforeach
            </ol>

            @if($results->hasPages())
                <nav class="club-matches-pagination" aria-label="{{ site_t('Phân trang kết quả') }}">
                    @if($page > 1)
                        <a href="{{ $resultUrl($page - 1) }}" rel="prev"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i> {{ site_t('Trang trước') }}</a>
                    @endif
                    <span>Trang {{ $page }} / {{ $results->lastPage() }}</span>
                    @if($results->hasMorePages())
                        <a href="{{ $resultUrl($page + 1) }}" rel="next">Trang sau <i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
                    @endif
                </nav>
            @endif
        @elseif(!$resultData['available'])
            @include('sell::pages.partials.match-empty', [
                'emptyIcon' => 'fa-solid fa-circle-exclamation',
                'emptyTitle' => site_t('Tạm thời chưa tải được kết quả'),
                'emptyMessage' => site_t('Vui lòng quay lại sau để xem kết quả mới nhất.'),
            ])
        @else
            @include('sell::pages.partials.match-empty', [
                'emptyIcon' => 'fa-regular fa-futbol',
                'emptyTitle' => site_t('Chưa có kết quả phù hợp'),
                'emptyMessage' => site_t('Hãy thử xem tất cả giải đấu hoặc chọn sân đấu khác.'),
                'resetUrl' => $filterQuery ? route('get.match.result') : null,
            ])
        @endif
    </section>
@endsection
