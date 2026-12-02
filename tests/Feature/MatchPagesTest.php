<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Modules\Sell\Services\FstatsMatches;
use Modules\Sell\Services\FstatsStandings;
use Tests\TestCase;

class MatchPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::put('sell.site_info.v1', (object) ['logo' => '']);
    }

    public function test_historical_standings_are_visible_in_the_initial_html(): void
    {
        $this->mock(FstatsStandings::class, static function ($feed) {
            $feed->shouldReceive('seasons')->andReturn([
                ['id' => 46, 'label' => '2026/2027'],
                ['id' => 28, 'label' => '2025/2026'],
            ]);
            $feed->shouldReceive('defaultSeasonId')->andReturn(46);
            $feed->shouldReceive('seasonData')->with(28)->andReturn([
                'source' => 'https://fstats.ai/',
                'tournament' => ['logo' => '', 'name' => 'V.League 1', 'label' => '2025/2026'],
                'standings' => [[
                    'rank' => 1,
                    'team' => ['id' => 1, 'name' => 'Thép Xanh Nam Định', 'logo' => ''],
                    'points' => 7,
                    'played' => 3,
                    'won' => 2,
                    'drawn' => 1,
                    'lost' => 0,
                    'goalsFor' => 8,
                    'goalsAgainst' => 2,
                    'goalDifference' => 6,
                    'form' => ['W', 'D'],
                ]],
            ]);
        });

        $this->get('http://localhost/rank?season=28')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="http://localhost/rank?season=28">', false)
            ->assertSee('class="club-standings-table__club"', false)
            ->assertSee('class="club-standings-table__points">7</td>', false)
            ->assertSee('application/ld+json');
    }

    public function test_results_paginate_after_filtering_and_use_distinct_canonical_urls(): void
    {
        $match = [
            'date' => '2026-09-04T18:00:00+07:00',
            'round' => 'Vòng 1',
            'league' => 'V.League 1',
            'league_logo' => '',
            'venue' => 'home',
            'stadium' => 'Thiên Trường',
            'home_team' => ['name' => 'Thép Xanh Nam Định', 'logo' => ''],
            'away_team' => ['name' => 'Đội khách', 'logo' => ''],
            'home_score' => 2,
            'away_score' => 0,
            'penalty' => null,
        ];
        $lastMatch = array_replace($match, [
            'venue' => 'away',
            'home_team' => ['name' => 'Đội chủ nhà', 'logo' => ''],
            'away_team' => $match['home_team'],
        ]);
        $matches = array_merge(array_fill(0, 12, $match), [$lastMatch]);

        $this->mock(FstatsMatches::class, static function ($feed) use ($matches) {
            $feed->shouldReceive('data')->with(null)->andReturn([
                'source' => 'https://fstats.ai/',
                'available' => true,
                'tournaments' => [],
                'tournament' => ['name' => 'Tất cả giải đấu'],
                'matches' => $matches,
            ]);
        });

        $this->get('http://localhost/result?page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="http://localhost/result?page=2">', false)
            ->assertSee('href="http://localhost/result" rel="prev"', false)
            ->assertSee('Đội chủ nhà gặp Thép Xanh Nam Định');

        $this->get('http://localhost/result?venue=away')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('Đội chủ nhà gặp Thép Xanh Nam Định')
            ->assertDontSee('Thép Xanh Nam Định gặp Đội khách');

        $this->get('http://localhost/result?venue=away&page=2')->assertNotFound();
    }
}
