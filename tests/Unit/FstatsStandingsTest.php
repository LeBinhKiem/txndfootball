<?php

namespace Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;
use Modules\Sell\Services\FstatsStandings;
use Tests\TestCase;

class FstatsStandingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_it_loads_and_normalizes_the_fstats_season_table(): void
    {
        $history = [];
        $historyMiddleware = Middleware::history($history);
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'compSeason' => [[
                    'seasonId' => 46,
                    'label' => '2026/2027',
                    'name' => 'Vô địch Quốc gia LPBank 2026/27',
                    'nameShort' => 'LPBank V.League 1 - 2026/27',
                ]],
            ])),
            new Response(200, [], json_encode([
                'label' => '2026/2027',
                'league' => [
                    'logo' => 'https://cdn.fstats.ai/vleague.png',
                    'nameShort' => 'LPBank V.League 1 - 2026/27',
                ],
            ])),
            new Response(200, [], json_encode([
                [
                    'teamId' => 1,
                    'logo' => 'https://cdn.fstats.ai/nam-dinh.png',
                    'teamShortName' => 'Nam Định',
                    'name' => 'Thép Xanh Nam Định',
                    'numOfMatch' => 4,
                    'numOfWin' => 2,
                    'numOfDraw' => 1,
                    'numOfLost' => 1,
                    'goalFor' => 8,
                    'goalAgainst' => 5,
                    'goalDifference' => 3,
                    'score' => 7,
                    'rank' => 2,
                    'form' => ['T', 'H', 'B', 'T'],
                ],
                [
                    'teamId' => 4,
                    'logo' => 'https://cdn.fstats.ai/cahn.png',
                    'teamShortName' => 'CA Hà Nội',
                    'name' => 'Công An Hà Nội',
                    'numOfMatch' => 3,
                    'numOfWin' => 3,
                    'numOfDraw' => 0,
                    'numOfLost' => 0,
                    'goalFor' => 6,
                    'goalAgainst' => 0,
                    'goalDifference' => 6,
                    'score' => 9,
                    'rank' => 1,
                    'form' => ['T', 'T', 'T'],
                ],
            ])),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push($historyMiddleware);
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => $stack,
        ]);
        $feed = new FstatsStandings($client);

        $seasons = $feed->seasons();
        $data = $feed->seasonData(46);

        $this->assertSame(46, $feed->defaultSeasonId());
        $this->assertSame('2026/2027', $seasons[0]['label']);
        $this->assertSame('live', $data['tableMode']);
        $this->assertSame('LPBank V.League 1 - 2026/27', $data['tournament']['name']);
        $this->assertCount(2, $data['standings']);
        $this->assertSame('Công An Hà Nội', $data['standings'][0]['team']['name']);
        $this->assertSame(9, $data['standings'][0]['points']);
        $this->assertSame(6, $data['standings'][0]['goalsFor']);
        $this->assertSame(0, $data['standings'][0]['goalsAgainst']);
        $this->assertSame(6, $data['standings'][0]['goalDifference']);
        $this->assertSame(['T', 'T', 'T'], $data['standings'][0]['form']);
        $this->assertSame('Thép Xanh Nam Định', $data['standings'][1]['team']['name']);
        $this->assertSame(7, $data['standings'][1]['points']);
        $this->assertStringContainsString('mua-giai=2026%2F2027.46', $data['source']);

        $this->assertSame('/fbs/api/public/league/season/1', $history[0]['request']->getUri()->getPath());
        $this->assertSame('/fbs/api/public/league/overview/46', $history[1]['request']->getUri()->getPath());
        $this->assertSame('/fbs/api/public/league/table/46/real-time', $history[2]['request']->getUri()->getPath());
    }

    public function test_historical_seasons_keep_using_the_standard_table(): void
    {
        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], json_encode([["teamId" => 1, "rank" => 1]])),
        ]));
        $stack->push(Middleware::history($history));
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => $stack,
        ]);
        $feed = new FstatsStandings($client);

        $standings = $feed->standings(28);

        $this->assertCount(1, $standings);
        $this->assertSame('/fbs/api/public/league/table/28', $history[0]['request']->getUri()->getPath());
    }

    public function test_it_keeps_the_current_season_available_when_fstats_is_temporarily_unavailable(): void
    {
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => HandlerStack::create(new MockHandler([
                new Response(500),
            ])),
        ]);
        $feed = new FstatsStandings($client);

        $this->assertSame([46], array_column($feed->seasons(), 'id'));
        $this->assertSame('2026/2027', $feed->seasons()[0]['label']);
    }
}
