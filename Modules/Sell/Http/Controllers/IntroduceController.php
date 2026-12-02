<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class IntroduceController extends Controller
{
    public function index()
    {
        $info = DB::table('info')->first();

        return view('sell::pages.introduce', compact('info'));
    }
}
