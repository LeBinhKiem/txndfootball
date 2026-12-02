<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Products\Enums\ProductEnum;
use Modules\Products\Models\Banner;
use Modules\Products\Models\BLogs;
use Modules\Products\Models\Products;
use Modules\Sell\Services\FstatsSchedule;
use Modules\Sell\Services\FstatsStandings;

class HomeController extends Controller
{
    public function index(FstatsSchedule $scheduleFeed, FstatsStandings $standingsFeed)
    {
        $viewData = Cache::remember(
            'sell.homepage.data.v3',
            now()->addMinutes(5),
            function () use ($scheduleFeed, $standingsFeed) {
                $items = Products::query()
                    ->select(['id', 'category_id', 'name', 'image', 'vote', 'price', 'percent_sale'])
                    ->with('category:id,name')
                    ->where('status', ProductEnum::STATUS_ACTIVE)
                    ->latest()
                    ->limit(3)
                    ->get();

                $blogs = BLogs::query()
                    ->select(['id', 'title', 'slug', 'logo', 'short_description', 'created_at'])
                    ->where('status', 1)
                    ->latest()
                    ->limit(4)
                    ->get();

                $medias = DB::table('medias')
                    ->select(['id', 'title', 'image', 'youtube', 'created_at'])
                    ->latest()
                    ->limit(4)
                    ->get();

                return [
                    'items' => $items,
                    'blogs' => $blogs,
                    'nextMatch' => $scheduleFeed->nextMatch(),
                    'ranks' => array_slice(
                        $standingsFeed->standings(FstatsStandings::DEFAULT_SEASON_ID),
                        0,
                        6
                    ),
                    'medias' => $medias,
                ];
            }
        );

        $viewData['info'] = DB::table('info')->first();
        $viewData['banners'] = Banner::query()
            ->where('is_visible', true)
            ->inDisplayOrder()
            ->get(['id', 'image_path', 'alt_text', 'alt_text_en']);

        return view("sell::pages.home")->with($viewData);
    }

}
