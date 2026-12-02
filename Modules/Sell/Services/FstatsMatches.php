<?php

namespace Modules\Sell\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FstatsMatches
{
    public const SEASON_ID = 46;
    public const CLUB_ID = 1;

    private const API_BASE_URI = 'https://api.fstats.ai/';
    private const CACHE_KEY_PREFIX = 'sell.matches.fstats.v3.season.';
    private const CLUB_NAME = 'Thép Xanh Nam Định';
    private const TIMEZONE = 'Asia/Ho_Chi_Minh';

    private const TOURNAMENTS = [
        46 => [
            'name' => 'LPBank V.League 1 - 2026/27',
            'seasonLabel' => '2026/2027',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2026%2F2027.46',
        ],
        28 => [
            'name' => 'LPBank V.League 1 - 2025/26',
            'seasonLabel' => '2025/2026',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2025%2F2026.28',
        ],
        19 => [
            'name' => 'LPBank V.League 1 - 2024/25',
            'seasonLabel' => '2024/2025',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2024%2F2025.19',
        ],
        1 => [
            'name' => 'V.League 1 - 2023/24',
            'seasonLabel' => '2023/2024',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2023%2F2024.1',
        ],
        4 => [
            'name' => 'V.League 1 - 2023',
            'seasonLabel' => '2023',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2023.4',
        ],
        7 => [
            'name' => 'V.League 1 - 2022',
            'seasonLabel' => '2022',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2022.7',
        ],
        10 => [
            'name' => 'LS V.League 1 - 2021',
            'seasonLabel' => '2021',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2021.10',
        ],
        13 => [
            'name' => 'LS V.League 1 - 2020',
            'seasonLabel' => '2020',
            'source' => 'https://fstats.ai/en/club/Thep-Xanh-Nam-Dinh.1/thong-ke-clb?giai-dau=Vleague.1&mua-giai=2020.13',
        ],
        40 => [
            'name' => 'Cúp Quốc gia 2025/26',
            'seasonLabel' => '2025/2026',
            'source' => 'https://fstats.ai/national',
        ],
        34 => [
            'name' => 'Siêu Cúp Bóng đá Quốc gia 2024/25',
            'seasonLabel' => '2024/2025',
            'source' => 'https://fstats.ai/national',
        ],
    ];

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

    public function tournaments(): array
    {
        $tournaments = [];

        foreach (self::TOURNAMENTS as $seasonId => $tournament) {
            $tournaments[] = [
                'id' => $seasonId,
                'name' => $tournament['name'],
                'seasonLabel' => $tournament['seasonLabel'],
            ];
        }

        return $tournaments;
    }

    public function hasTournament(int $seasonId): bool
    {
        return isset(self::TOURNAMENTS[$seasonId]);
    }

    public function data(int $seasonId = null): array
    {
        if ($seasonId !== null && !$this->hasTournament($seasonId)) {
            $seasonId = null;
        }

        if ($seasonId !== null) {
            $seasonData = $this->loadTournament($seasonId);

            return $seasonData ?: $this->emptyData(false, $seasonId);
        }

        $data = $this->emptyData(false);
        $loadedTournamentCount = 0;

        $tournamentDataSet = $this->loadTournaments(array_keys(self::TOURNAMENTS));

        foreach (array_keys(self::TOURNAMENTS) as $tournamentSeasonId) {
            if (!isset($tournamentDataSet[$tournamentSeasonId])) {
                continue;
            }

            $loadedTournamentCount++;
            $data['matches'] = array_merge(
                $data['matches'],
                $tournamentDataSet[$tournamentSeasonId]['matches']
            );
        }

        usort($data['matches'], static function ($first, $second) {
            return strcmp($second['date'], $first['date']);
        });

        $data['available'] = $loadedTournamentCount > 0;

        return $data;
    }

    private function loadTournament(int $seasonId): ?array
    {
        $cacheKey = $this->cacheKey($seasonId);
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $payload = $this->getJson('fbs/api/public/league/schedule/' . $seasonId);
            $data = $this->normalize($payload, $seasonId);
            Cache::put($cacheKey, $data, now()->addMinutes(5));

            return $data;
        } catch (\Throwable $exception) {
            $this->logFailure($seasonId, $exception);

            return null;
        }
    }

    private function loadTournaments(array $seasonIds): array
    {
        $loaded = [];
        $promises = [];

        foreach ($seasonIds as $seasonId) {
            $cacheKey = $this->cacheKey($seasonId);
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                $loaded[$seasonId] = $cached;
                continue;
            }

            $promises[$seasonId] = $this->client->requestAsync(
                'GET',
                'fbs/api/public/league/schedule/' . $seasonId
            );
        }

        if (empty($promises)) {
            return $loaded;
        }

        foreach (Utils::settle($promises)->wait() as $seasonId => $result) {
            if (($result['state'] ?? '') !== 'fulfilled') {
                $this->logFailure($seasonId, $result['reason'] ?? new \RuntimeException('Fstats request failed.'));
                continue;
            }

            try {
                $payload = $this->decodeResponse($result['value']);
                $data = $this->normalize($payload, (int) $seasonId);
                Cache::put($this->cacheKey((int) $seasonId), $data, now()->addMinutes(5));
                $loaded[(int) $seasonId] = $data;
            } catch (\Throwable $exception) {
                $this->logFailure((int) $seasonId, $exception);
            }
        }

        return $loaded;
    }

    public function normalize(array $payload, int $seasonId = self::SEASON_ID): array
    {
        $data = $this->emptyData(true, $seasonId);
        $matches = [];

        foreach ($payload['schedule'] ?? [] as $round) {
            if (!is_array($round)) {
                continue;
            }

            foreach ($round['matchInfoDTOList'] ?? [] as $match) {
                if (!is_array($match) || !$this->belongsToClub($match) || !$this->isCompleted($match)) {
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
            return strcmp($second['date'], $first['date']);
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
            $date = Carbon::parse($match['matchStartDate'])->setTimezone(self::TIMEZONE)->toIso8601String();
        } catch (\Throwable $exception) {
            return null;
        }

        $homeScore = (int) $match['team1TotalGoal'];
        $awayScore = (int) $match['team2TotalGoal'];
        $homePenalty = $this->nullableInteger($match['team1PenaltyShootoutGoal'] ?? null);
        $awayPenalty = $this->nullableInteger($match['team2PenaltyShootoutGoal'] ?? null);

        return [
            'id' => (int) ($match['matchId'] ?? 0),
            'date' => $date,
            'round' => (string) ($match['roundName'] ?? $round['name'] ?? ''),
            'league' => (string) ($match['leagueNameShort'] ?? ''),
            'league_logo' => (string) ($match['leagueLogo'] ?? ''),
            'venue' => (int) ($match['team1Id'] ?? 0) === self::CLUB_ID ? 'home' : 'away',
            'stadium' => (string) ($match['stadiumName'] ?? ''),
            'home_team' => $this->team($match, 1),
            'away_team' => $this->team($match, 2),
            'home_score' => $homeScore,
            'away_score' => $awayScore,
            'result' => $homeScore . ' - ' . $awayScore,
            'penalty' => $homePenalty !== null && $awayPenalty !== null && ($homePenalty > 0 || $awayPenalty > 0)
                ? $homePenalty . ' - ' . $awayPenalty
                : null,
        ];
    }

    private function team(array $match, int $number): array
    {
        return [
            'id' => (int) ($match['team' . $number . 'Id'] ?? 0),
            'name' => (string) ($match['team' . $number . 'Name'] ?? ''),
            'short_name' => (string) ($match['team' . $number . 'ShortName'] ?? ''),
            'logo' => (string) ($match['team' . $number . 'Logo'] ?? ''),
        ];
    }

    private function belongsToClub(array $match): bool
    {
        return (int) ($match['team1Id'] ?? 0) === self::CLUB_ID
            || (int) ($match['team2Id'] ?? 0) === self::CLUB_ID;
    }

    private function isCompleted(array $match): bool
    {
        return (int) ($match['matchStatus'] ?? -1) === 2
            && is_numeric($match['team1TotalGoal'] ?? null)
            && is_numeric($match['team2TotalGoal'] ?? null);
    }

    private function nullableInteger($value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private function getJson(string $path): array
    {
        return $this->decodeResponse($this->client->request('GET', $path));
    }

    private function decodeResponse($response): array
    {
        $payload = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($payload)) {
            throw new \UnexpectedValueException('Fstats returned an invalid response.');
        }

        return $payload;
    }

    private function cacheKey(int $seasonId): string
    {
        return self::CACHE_KEY_PREFIX . $seasonId . '.club.' . self::CLUB_ID;
    }

    private function logFailure(int $seasonId, \Throwable $exception): void
    {
        Log::warning('Could not load Fstats match results', [
            'season_id' => $seasonId,
            'club_id' => self::CLUB_ID,
            'error' => $exception->getMessage(),
        ]);
    }

    private function emptyData(bool $available, int $seasonId = null): array
    {
        $selectedTournament = $seasonId !== null && isset(self::TOURNAMENTS[$seasonId])
            ? self::TOURNAMENTS[$seasonId]
            : null;

        return [
            'available' => $available,
            'seasonId' => $seasonId,
            'seasonLabel' => $selectedTournament['seasonLabel'] ?? 'Tất cả mùa giải',
            'selectedTournament' => $seasonId,
            'tournaments' => $this->tournaments(),
            'club' => [
                'id' => self::CLUB_ID,
                'name' => self::CLUB_NAME,
            ],
            'tournament' => [
                'name' => $selectedTournament['name'] ?? 'Tất cả giải đấu',
                'logo' => '',
            ],
            'currentRound' => null,
            'matches' => [],
            'source' => $selectedTournament['source'] ?? 'https://fstats.ai',
        ];
    }
}
