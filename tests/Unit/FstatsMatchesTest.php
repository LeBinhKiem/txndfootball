<?php

namespace Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;
use Modules\Sell\Services\FstatsMatches;
use Tests\TestCase;

class FstatsMatchesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_it_loads_only_completed_nam_dinh_results_from_the_fstats_season(): void
    {
        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], json_encode([
                'schedule' => [[
                    'idRound' => 1,
                    'name' => 'Vòng 1',
                    'matchInfoDTOList' => [
                        $this->match([
                            'matchId' => 100,
                            'matchStartDate' => '2026-09-04T11:00:00Z',
                            'team1Id' => 1,
                            'team1Name' => 'Thép Xanh Nam Định',
                            'team1TotalGoal' => 4,
                            'team2Id' => 7,
                            'team2Name' => 'Hoàng Anh Gia Lai',
                            'team2TotalGoal' => 0,
                        ]),
                        $this->match([
                            'matchId' => 101,
                            'matchStartDate' => '2026-09-11T11:00:00Z',
                            'team1Id' => 43,
                            'team1Name' => 'SHB Đà Nẵng',
                            'team1TotalGoal' => 3,
                            'team2Id' => 1,
                            'team2Name' => 'Thép Xanh Nam Định',
                            'team2TotalGoal' => 0,
                        ]),
                        $this->match([
                            'matchId' => 102,
                            'matchStatus' => 0,
                            'team1Id' => 1,
                            'team1TotalGoal' => null,
                            'team2Id' => 4,
                            'team2TotalGoal' => null,
                        ]),
                        $this->match([
                            'matchId' => 103,
                            'team1Id' => 4,
                            'team2Id' => 19,
                        ]),
                    ],
                ]],
                'currentRound' => 6,
            ], JSON_UNESCAPED_UNICODE)),
        ]));
        $stack->push(Middleware::history($history));
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => $stack,
        ]);

        $data = (new FstatsMatches($client))->data(46);

        $this->assertTrue($data['available']);
        $this->assertSame(46, $data['seasonId']);
        $this->assertSame(46, $data['selectedTournament']);
        $this->assertCount(10, $data['tournaments']);
        $this->assertSame(6, $data['currentRound']);
        $this->assertSame('LPBank V.League 1 - 2026/27', $data['tournament']['name']);
        $this->assertSame('https://cdn.fstats.ai/league.png', $data['tournament']['logo']);
        $this->assertCount(2, $data['matches']);
        $this->assertSame(101, $data['matches'][0]['id']);
        $this->assertSame('away', $data['matches'][0]['venue']);
        $this->assertSame('3 - 0', $data['matches'][0]['result']);
        $this->assertSame('2026-09-11T18:00:00+07:00', $data['matches'][0]['date']);
        $this->assertSame(100, $data['matches'][1]['id']);
        $this->assertSame('home', $data['matches'][1]['venue']);
        $this->assertStringContainsString('mua-giai=2026%2F2027.46', $data['source']);
        $this->assertSame(
            '/fbs/api/public/league/schedule/46',
            $history[0]['request']->getUri()->getPath()
        );
    }

    public function test_it_returns_an_unavailable_state_when_fstats_cannot_be_reached(): void
    {
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => HandlerStack::create(new MockHandler([
                new Response(500),
            ])),
        ]);

        $data = (new FstatsMatches($client))->data(46);

        $this->assertFalse($data['available']);
        $this->assertSame([], $data['matches']);
        $this->assertSame('Thép Xanh Nam Định', $data['club']['name']);
    }

    public function test_it_combines_results_when_all_tournaments_are_selected(): void
    {
        $seasonIds = [46, 28, 19, 1, 4, 7, 10, 13, 40, 34];
        $responses = [];

        foreach ($seasonIds as $index => $seasonId) {
            $responses[] = new Response(200, [], json_encode([
                'schedule' => [[
                    'name' => 'Vòng 1',
                    'matchInfoDTOList' => [$this->match([
                        'matchId' => 300 + $index,
                        'leagueId' => $seasonId,
                        'leagueNameShort' => 'V.League season ' . $seasonId,
                        'matchStartDate' => sprintf('2026-%02d-01T11:00:00Z', 12 - $index),
                    ])],
                ]],
            ], JSON_UNESCAPED_UNICODE));
        }

        $history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => $stack,
        ]);

        $data = (new FstatsMatches($client))->data();

        $this->assertTrue($data['available']);
        $this->assertNull($data['selectedTournament']);
        $this->assertSame('Tất cả giải đấu', $data['tournament']['name']);
        $this->assertCount(10, $data['tournaments']);
        $this->assertCount(10, $data['matches']);
        $this->assertSame(300, $data['matches'][0]['id']);
        $this->assertSame(
            $seasonIds,
            array_map(static function ($transaction) {
                return (int) basename($transaction['request']->getUri()->getPath());
            }, $history)
        );
    }

    private function match(array $overrides): array
    {
        return array_merge([
            'leagueId' => 46,
            'leagueNameShort' => 'LPBank V.League 1 - 2026/27',
            'leagueLogo' => 'https://cdn.fstats.ai/league.png',
            'roundId' => 1,
            'roundName' => 'Vòng 1',
            'matchId' => 1,
            'matchStartDate' => '2026-09-01T11:00:00Z',
            'matchStatus' => 2,
            'team1Id' => 1,
            'team1Name' => 'Thép Xanh Nam Định',
            'team1ShortName' => 'Nam Định',
            'team1Logo' => 'https://cdn.fstats.ai/nam-dinh.png',
            'team1TotalGoal' => 1,
            'team1PenaltyShootoutGoal' => 0,
            'team2Id' => 4,
            'team2Name' => 'Công An Hà Nội',
            'team2ShortName' => 'CA Hà Nội',
            'team2Logo' => 'https://cdn.fstats.ai/cahn.png',
            'team2TotalGoal' => 0,
            'team2PenaltyShootoutGoal' => 0,
            'stadiumName' => null,
        ], $overrides);
    }
}
