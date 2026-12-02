<?php

namespace Modules\Sell\Services;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FstatsStandings
{
    public const DEFAULT_SEASON_ID = 46;

    private const LEAGUE_TYPE_ID = 1;
    private const API_BASE_URI = 'https://api.fstats.ai/';
    private const SEASONS_CACHE_KEY = 'sell.rank.fstats.seasons';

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

    public function seasons(): array
    {
        $cached = Cache::get(self::SEASONS_CACHE_KEY);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        try {
            $payload = $this->getJson('fbs/api/public/league/season/' . self::LEAGUE_TYPE_ID);
            $seasons = [];

            foreach ($payload['compSeason'] ?? [] as $season) {
                if (!isset($season['seasonId']) || !is_numeric($season['seasonId'])) {
                    continue;
                }

                $seasons[] = [
                    'id' => (int) $season['seasonId'],
                    'label' => (string) ($season['label'] ?? ''),
                    'name' => (string) ($season['name'] ?? ''),
                    'nameShort' => (string) ($season['nameShort'] ?? ''),
                ];
            }

            if (!empty($seasons)) {
                Cache::put(self::SEASONS_CACHE_KEY, $seasons, now()->addHours(6));
                return $seasons;
            }
        } catch (\Throwable $exception) {
            $this->logFailure('seasons', $exception);
        }

        return [[
            'id' => self::DEFAULT_SEASON_ID,
            'label' => '2026/2027',
            'name' => 'Vô địch Quốc gia LPBank 2026/27',
            'nameShort' => 'LPBank V.League 1 - 2026/27',
        ]];
    }

    public function defaultSeasonId(): int
    {
        foreach ($this->seasons() as $season) {
            if ($season['id'] === self::DEFAULT_SEASON_ID) {
                return self::DEFAULT_SEASON_ID;
            }
        }

        return (int) $this->seasons()[0]['id'];
    }

    public function hasSeason(int $seasonId): bool
    {
        foreach ($this->seasons() as $season) {
            if ($season['id'] === $seasonId) {
                return true;
            }
        }

        return false;
    }

    public function seasonData(int $seasonId): array
    {
        return [
            'seasonId' => $seasonId,
            'tableMode' => $this->isCurrentSeason($seasonId) ? 'live' : 'standard',
            'tournament' => $this->overview($seasonId),
            'standings' => $this->standings($seasonId),
            'source' => 'https://fstats.ai/en/vleague/tong-quan?mua-giai=' . rawurlencode($this->seasonLabel($seasonId) . '.' . $seasonId),
        ];
    }

    public function standings(int $seasonId): array
    {
        $isCurrentSeason = $this->isCurrentSeason($seasonId);
        $tableMode = $isCurrentSeason ? 'live' : 'standard';
        $cacheKey = 'sell.rank.fstats.table.' . $tableMode . '.' . $seasonId;
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $tablePath = 'fbs/api/public/league/table/' . $seasonId;
            if ($isCurrentSeason) {
                $tablePath .= '/real-time';
            }

            $payload = $this->getJson($tablePath);
            $standings = [];

            foreach ($payload as $index => $row) {
                if (!is_array($row)) {
                    continue;
                }

                $standings[] = [
                    'rank' => (int) ($row['rank'] ?? $index + 1),
                    'team' => [
                        'id' => (int) ($row['teamId'] ?? 0),
                        'name' => (string) ($row['name'] ?? $row['teamShortName'] ?? ''),
                        'shortName' => (string) ($row['teamShortName'] ?? ''),
                        'logo' => (string) ($row['logo'] ?? ''),
                    ],
                    'played' => (int) ($row['numOfMatch'] ?? 0),
                    'won' => (int) ($row['numOfWin'] ?? 0),
                    'drawn' => (int) ($row['numOfDraw'] ?? 0),
                    'lost' => (int) ($row['numOfLost'] ?? 0),
                    'goalsFor' => (int) ($row['goalFor'] ?? 0),
                    'goalsAgainst' => (int) ($row['goalAgainst'] ?? 0),
                    'goalDifference' => (int) ($row['goalDifference'] ?? 0),
                    'points' => (int) ($row['score'] ?? 0),
                    'form' => array_values((array) ($row['form'] ?? [])),
                    'isLive' => (bool) ($row['isLive'] ?? false),
                ];
            }

            usort($standings, static function ($first, $second) {
                return $first['rank'] <=> $second['rank'];
            });

            Cache::put(
                $cacheKey,
                $standings,
                $isCurrentSeason ? now()->addSeconds(30) : now()->addMinutes(15)
            );
            return $standings;
        } catch (\Throwable $exception) {
            $this->logFailure('table', $exception, $seasonId);
            return [];
        }
    }

    public function overview(int $seasonId): array
    {
        $cacheKey = 'sell.rank.fstats.overview.' . $seasonId;
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $payload = $this->getJson('fbs/api/public/league/overview/' . $seasonId);
            $league = is_array($payload['league'] ?? null) ? $payload['league'] : [];
            $overview = [
                'name' => (string) ($league['nameShort'] ?? $league['name'] ?? $this->seasonName($seasonId)),
                'logo' => (string) ($league['logo'] ?? ''),
                'label' => (string) ($payload['label'] ?? $this->seasonLabel($seasonId)),
            ];

            Cache::put($cacheKey, $overview, now()->addHours(6));
            return $overview;
        } catch (\Throwable $exception) {
            $this->logFailure('overview', $exception, $seasonId);

            return [
                'name' => $this->seasonName($seasonId),
                'logo' => '',
                'label' => $this->seasonLabel($seasonId),
            ];
        }
    }

    private function seasonLabel(int $seasonId): string
    {
        foreach ($this->seasons() as $season) {
            if ($season['id'] === $seasonId) {
                return $season['label'];
            }
        }

        return '';
    }

    private function isCurrentSeason(int $seasonId): bool
    {
        return $seasonId === self::DEFAULT_SEASON_ID;
    }

    private function seasonName(int $seasonId): string
    {
        foreach ($this->seasons() as $season) {
            if ($season['id'] === $seasonId) {
                return $season['nameShort'] ?: $season['name'];
            }
        }

        return 'V.League 1';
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

    private function logFailure(string $resource, \Throwable $exception, int $seasonId = null): void
    {
        Log::warning('Could not load Fstats standings data', [
            'resource' => $resource,
            'season_id' => $seasonId,
            'error' => $exception->getMessage(),
        ]);
    }
}
