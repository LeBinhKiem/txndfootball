@extends('sell::layouts.matches')

@php
    $seasonLabel = $scheduleData['seasonLabel'];
    $tournament = $scheduleData['tournament'];
    $matchHeading = site_t('Lịch thi đấu');
    $matchIntro = site_t('Theo dõi các trận sắp tới của Thép Xanh Nam Định FC.');
    $matchPageTitle = site_t('Lịch thi đấu V.League') . ($seasonLabel ? ' ' . $seasonLabel : '');
    $matchDescription = site_t('Lịch thi đấu Thép Xanh Nam Định mùa :season. Xem ngày giờ, đối thủ và sân vận động của các trận sắp tới tại V.League 1.', ['season' => $seasonLabel]);
    $matchCanonical = route('get.match.schedule', $venue ? ['venue' => $venue] : []);
    $matchNoIndex = $venue !== null;
    $matchSource = $scheduleData['source'];
@endphp

@section('match_content')
    <section aria-labelledby="schedule-list-title">
        <div class="club-matches-toolbar">
            <div>
                <h2 id="schedule-list-title">{{ site_t('Các trận sắp tới') }}</h2>
                <p>{{ $tournament['name'] }}</p>
            </div>
            @if($scheduleData['matches'])
                @include('sell::pages.partials.match-venue-filter', [
                    'filterRoute' => 'get.match.schedule',
                    'filterQuery' => [],
                ])
            @endif
        </div>

        @if($matches)
            <ol class="club-matches-list">
                @foreach($matches as $match)
                    <li>
                        @include('sell::pages.partials.match-card', [
                            'isResult' => false,
                            'featured' => $loop->first,
                            'tournamentName' => $tournament['name'],
                        ])
                    </li>
                @endforeach
            </ol>
        @elseif(!$scheduleData['available'])
            @include('sell::pages.partials.match-empty', [
                'emptyIcon' => 'fa-solid fa-circle-exclamation',
                'emptyTitle' => site_t('Tạm thời chưa tải được lịch thi đấu'),
                'emptyMessage' => site_t('Vui lòng quay lại sau để xem lịch thi đấu mới nhất.'),
            ])
        @else
            @include('sell::pages.partials.match-empty', [
                'emptyIcon' => 'fa-regular fa-calendar-days',
                'emptyTitle' => $venue ? site_t('Không có trận phù hợp') : site_t('Chưa có lịch thi đấu mới'),
                'emptyMessage' => $venue ? site_t('Hãy chọn sân đấu khác để xem thêm trận.') : site_t('Lịch các trận sắp tới sẽ được hiển thị khi có thông tin.'),
                'resetUrl' => $venue ? route('get.match.schedule') : null,
            ])
        @endif
    </section>
@endsection
