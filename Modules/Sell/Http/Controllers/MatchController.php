<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Sell\Services\FstatsMatches;
use Modules\Sell\Services\FstatsSchedule;
use Modules\Sell\Services\FstatsStandings;

class MatchController extends Controller
{
    public function schedule(Request $request, FstatsSchedule $feed)
    {
        $data = $feed->data();
        $venue = $this->selectedVenue($request);

        return view('sell::pages.schedule', [
            'position' => 'schedule',
            'scheduleData' => $data,
            'matches' => $this->filterByVenue($data['matches'], $venue),
            'venue' => $venue,
        ]);
    }

    public function rank(Request $request, FstatsStandings $feed)
    {
        $seasons = $feed->seasons();
        $defaultSeasonId = $feed->defaultSeasonId();
        $requestedSeasonId = filter_var($request->query('season'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $selectedSeasonId = in_array($requestedSeasonId, array_column($seasons, 'id'), true)
            ? $requestedSeasonId
            : $defaultSeasonId;

        return view('sell::pages.rank', [
            'position' => 'rank',
            'seasons' => $seasons,
            'defaultSeasonId' => $defaultSeasonId,
            'selectedSeasonId' => $selectedSeasonId,
            'rankData' => $feed->seasonData($selectedSeasonId),
        ]);
    }

    public function rankData($season, FstatsStandings $feed)
    {
        $seasonId = (int) $season;
        if (!$feed->hasSeason($seasonId)) {
            abort(404);
        }

        return response()->json($feed->seasonData($seasonId));
    }

    public function result(Request $request, FstatsMatches $feed)
    {
        $requestedTournament = filter_var($request->query('tournament'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $selectedTournament = $requestedTournament && $feed->hasTournament($requestedTournament)
            ? $requestedTournament
            : null;
        $data = $feed->data($selectedTournament);
        $venue = $this->selectedVenue($request);
        $matches = $this->filterByVenue($data['matches'], $venue);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 12;

        if ($data['available']) {
            abort_if($page > max(1, (int) ceil(count($matches) / $perPage)), 404);
        }

        $results = new LengthAwarePaginator(
            $matches ? array_slice($matches, ($page - 1) * $perPage, $perPage) : [],
            count($matches),
            $perPage,
            $page
        );

        return view('sell::pages.result', [
            'position' => 'result',
            'resultData' => $data,
            'results' => $results,
            'selectedTournament' => $selectedTournament,
            'venue' => $venue,
        ]);
    }

    private function selectedVenue(Request $request): ?string
    {
        $venue = $request->query('venue');

        return in_array($venue, ['home', 'away'], true) ? $venue : null;
    }

    private function filterByVenue(array $matches, ?string $venue): array
    {
        if ($venue === null) {
            return $matches;
        }

        return array_values(array_filter($matches, static function (array $match) use ($venue) {
            return $match['venue'] === $venue;
        }));
    }
}
