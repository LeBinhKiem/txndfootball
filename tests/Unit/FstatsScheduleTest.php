<?php

namespace Tests\Unit;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;
use Modules\Sell\Services\FstatsSchedule;
use Tests\TestCase;

class FstatsScheduleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_it_loads_pending_nam_dinh_matches_from_the_latest_fstats_season(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-12 15:00:00', 'Asia/Ho_Chi_Minh'));

        try {
            $history = [];
            $stack = HandlerStack::create(new MockHandler([
                new Response(200, [], json_encode([
                    'schedule' => [[
                        'name' => 'Vòng 8',
                        'matchInfoDTOList' => [
                            $this->match([
                                'matchId' => 801,
                                'matchStartDate' => '2026-11-21T11:00:00Z',
                                'matchStatus' => 0,
                            ]),
                            $this->match([
                                'matchId' => 701,
                                'matchStartDate' => '2026-11-06T11:00:00Z',
                                'matchStatus' => 5,
                                'team1Id' => 16,
                                'team1Name' => 'Hồng Lĩnh Hà Tĩnh',
                                'team2Id' => 1,
                                'team2Name' => 'Thép Xanh Nam Định',
                            ]),
                            $this->match([
                                'matchId' => 601,
                                'matchStatus' => 2,
                                'team1TotalGoal' => 3,
                                'team2TotalGoal' => 1,
                            ]),
                            $this->match([
                                'matchId' => 999,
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
            $feed = new FstatsSchedule($client);

            $data = $feed->data();
            $nextMatch = $feed->nextMatch();

            $this->assertTrue($data['available']);
            $this->assertSame(46, $data['seasonId']);
            $this->assertSame(6, $data['currentRound']);
            $this->assertCount(1, $data['matches']);
            $this->assertSame(801, $data['matches'][0]['id']);
            $this->assertSame('Sắp diễn ra', $data['matches'][0]['status_label']);
            $this->assertSame(801, $nextMatch['id']);
            $this->assertSame('2026-11-21T18:00:00+07:00', $nextMatch['date']);
            $this->assertSame('https://cdn.fstats.ai/nam-dinh.png', $nextMatch['home_team']['image']);
            $this->assertSame(
                '/fbs/api/public/league/schedule/46',
                $history[0]['request']->getUri()->getPath()
            );
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_it_returns_an_unavailable_state_when_fstats_cannot_be_reached(): void
    {
        $client = new Client([
            'base_uri' => 'https://api.fstats.ai/',
            'handler' => HandlerStack::create(new MockHandler([
                new Response(500),
            ])),
        ]);

        $data = (new FstatsSchedule($client))->data();

        $this->assertFalse($data['available']);
        $this->assertSame([], $data['matches']);
        $this->assertSame('2026/2027', $data['seasonLabel']);
    }

    private function match(array $overrides): array
    {
        return array_merge([
            'leagueId' => 46,
            'leagueNameShort' => 'LPBank V.League 1 - 2026/27',
            'leagueLogo' => 'https://cdn.fstats.ai/league.png',
            'roundId' => 8,
            'roundName' => 'Vòng 8',
            'matchId' => 1,
            'matchStartDate' => '2026-11-21T11:00:00Z',
            'matchStatus' => 0,
            'team1Id' => 1,
            'team1Name' => 'Thép Xanh Nam Định',
            'team1ShortName' => 'Nam Định',
            'team1Logo' => 'https://cdn.fstats.ai/nam-dinh.png',
            'team1TotalGoal' => null,
            'team2Id' => 31,
            'team2Name' => 'Hải Phòng',
            'team2ShortName' => 'Hải Phòng',
            'team2Logo' => 'https://cdn.fstats.ai/hai-phong.png',
            'team2TotalGoal' => null,
            'stadiumName' => null,
        ], $overrides);
    }
}
