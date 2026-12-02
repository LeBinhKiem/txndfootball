<?php

namespace Modules\Sell\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FstatsSchedule
{
    public const SEASON_ID = 46;
    public const CLUB_ID = 1;

    private const API_BASE_URI = 'https://api.fstats.ai/';
    private const CACHE_KEY = 'sell.schedule.fstats.v2.season.46.club.1';
    private const CLUB_NAME = 'Thép Xanh Nam Định';
    private const SEASON_LABEL = '2026/2027';
    private const TIMEZONE = 'Asia/Ho_Chi_Minh';
    private const TOURNAMENT_NAME = 'LPBank V.League 1 - 2026/27';

    private $client;

    public function __construct(ClientInterface $client = null)
    {
        $this->client = $client ?: new Client([
            'base_uri' => self::API_BASE_URI,
            'timeout' => 5,
            'connect_timeout' => 2,
            'headers' => [
                'Accept' => 'application/json',
                'Origin' => 'https://fstats.ai',
                'Referer' => 'https://fstats.ai/',
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0 Safari/537.36',
            ],
        ]);
    }

    public function data(): array
    {
        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $payload = $this->getJson('fbs/api/public/league/schedule/' . self::SEASON_ID);
            $data = $this->normalize($payload);
            Cache::put(self::CACHE_KEY, $data, now()->addMinutes(5));

            return $data;
        } catch (\Throwable $exception) {
            Log::warning('Could not load Fstats schedule', [
                'season_id' => self::SEASON_ID,
                'club_id' => self::CLUB_ID,
                'error' => $exception->getMessage(),
            ]);

            return $this->emptyData(false);
        }
    }

    public function nextMatch(): ?array
    {
        $now = Carbon::now(self::TIMEZONE);

        foreach ($this->data()['matches'] as $match) {
            if ($match['status'] === 0 && Carbon::parse($match['date'])->greaterThanOrEqualTo($now)) {
                return $match;
            }
        }

        return null;
    }

    public function normalize(array $payload): array
    {
        $data = $this->emptyData(true);
        $matches = [];

        foreach ($payload['schedule'] ?? [] as $round) {
            if (!is_array($round)) {
                continue;
            }

            foreach ($round['matchInfoDTOList'] ?? [] as $match) {
                if (!is_array($match) || !$this->belongsToClub($match) || !$this->isUpcoming($match)) {
                    continue;
                }

                $normalized = $this->normalizeMatch($match, $round);
                if ($normalized === null) {
                    continue;
                }

                if ($data['tournament']['logo'] === '' && !empty($match['leagueLogo'])) {
                    $data['tournament']['logo'] = (string) $match['leagueLogo'];
                }
                if (!empty($match['leagueNameShort'])) {
                    $data['tournament']['name'] = (string) $match['leagueNameShort'];
                }

                $matches[] = $normalized;
            }
        }

        usort($matches, static function ($first, $second) {
            return strcmp($first['date'], $second['date']);
        });

        $data['matches'] = $matches;
        $data['currentRound'] = isset($payload['currentRound']) ? (int) $payload['currentRound'] : null;

        return $data;
    }

    private function normalizeMatch(array $match, array $round): ?array
    {
        if (empty($match['matchStartDate']) || !is_string($match['matchStartDate'])) {
            return null;
        }

        try {
            $kickoff = Carbon::parse($match['matchStartDate'])->setTimezone(self::TIMEZONE);
        } catch (\Throwable $exception) {
            return null;
        }

        if ($kickoff->lessThan(Carbon::now(self::TIMEZONE))) {
            return null;
        }

        $status = (int) ($match['matchStatus'] ?? 0);

        return [
            'id' => (int) ($match['matchId'] ?? 0),
            'date' => $kickoff->toIso8601String(),
            'round' => (string) ($match['roundName'] ?? $round['name'] ?? ''),
            'league' => (string) ($match['leagueNameShort'] ?? self::TOURNAMENT_NAME),
            'league_logo' => (string) ($match['leagueLogo'] ?? ''),
            'venue' => (int) ($match['team1Id'] ?? 0) === self::CLUB_ID ? 'home' : 'away',
            'stadium' => (string) ($match['stadiumName'] ?? ''),
            'status' => $status,
            'status_label' => $this->statusLabel($status),
            'home_team' => $this->team($match, 1),
            'away_team' => $this->team($match, 2),
        ];
    }

    private function team(array $match, int $number): array
    {
        $logo = (string) ($match['team' . $number . 'Logo'] ?? '');

        return [
            'id' => (int) ($match['team' . $number . 'Id'] ?? 0),
            'name' => (string) ($match['team' . $number . 'Name'] ?? ''),
            'short_name' => (string) ($match['team' . $number . 'ShortName'] ?? ''),
            'logo' => $logo,
            'image' => $logo,
        ];
    }

    private function belongsToClub(array $match): bool
    {
        return (int) ($match['team1Id'] ?? 0) === self::CLUB_ID
            || (int) ($match['team2Id'] ?? 0) === self::CLUB_ID;
    }

    private function isUpcoming(array $match): bool
    {
        return (int) ($match['matchStatus'] ?? -1) === 0;
    }

    private function statusLabel(int $status): string
    {
        return 'Sắp diễn ra';
    }

    private function getJson(string $path): array
    {
        $response = $this->client->request('GET', $path);
        $payload = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($payload)) {
            throw new \UnexpectedValueException('Fstats returned an invalid response.');
        }

        return $payload;
    }

    private function emptyData(bool $available): array
    {
        return [
            'available' => $available,
            'seasonId' => self::SEASON_ID,
            'seasonLabel' => self::SEASON_LABEL,
            'club' => [
                'id' => self::CLUB_ID,
                'name' => self::CLUB_NAME,
            ],
            'tournament' => [
                'name' => self::TOURNAMENT_NAME,
                'logo' => '',
            ],
            'currentRound' => null,
            'matches' => [],
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/lich-thi-dau?giai-dau=Vleague.1&mua-giai=2026%2F2027.46',
        ];
    }
}
