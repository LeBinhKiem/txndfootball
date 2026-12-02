<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\YouTubeVideo;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    public function index()
    {
        $items = DB::table("medias")
            ->orderBy("created_at", "desc")
            ->orderBy("id", "desc")
            ->paginate(9);

        if ($items->isEmpty() && $items->currentPage() > 1) {
            abort(404);
        }

        $viewData["items"] = $items;

        return view("sell::pages.media")->with($viewData);
    }

    public function show($id)
    {
        $media = DB::table('medias')->where('id', $id)->first();
        abort_unless($media, 404);

        $related = DB::table('medias')
            ->where('id', '!=', $id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        return view('sell::pages.media-detail', [
            'media' => $media,
            'embedUrl' => YouTubeVideo::embedUrl((string) $media->youtube, true),
            'related' => $related,
        ]);
    }
}
