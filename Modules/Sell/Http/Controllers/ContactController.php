<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Products\Services\InfoService;

class ContactController extends Controller
{
    public function index(InfoService $infoService)
    {
        return view('sell::pages.contact', [
            'contactInfo' => $infoService->getFirst(),
        ]);
    }
}
