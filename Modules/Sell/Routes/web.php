<?php
use App\Support\SiteLocale;
use Illuminate\Support\Facades\Route;

SiteLocale::routes(function () {
    Route::prefix('')->group(function () {
        Route::get('/', 'HomeController@index')->name("get.sell.index");
        Route::get('detail/{id}', 'SellController@detail')->name("get.sell.detail");
        Route::get('store', 'SellController@search')->name("get.sell.search");
        Route::get('introduce', 'IntroduceController@index')->name("get.introduce.index");
        Route::get('contact', 'ContactController@index')->name("get.contact.index");
        Route::get('coaches', 'FormationController@coaches')->name("get.formation.coaches");
        Route::get('player', 'FormationController@player')->name("get.formation.player");
        Route::get('media', 'MediaController@index')->name("get.media.index");
        Route::get('media/{id}', 'MediaController@show')
            ->where('id', '[0-9]+')
            ->name('get.media.show');
        Route::get('schedule', 'MatchController@schedule')->name("get.match.schedule");
        Route::get('result', 'MatchController@result')->name("get.match.result");
        Route::get('rank', 'MatchController@rank')->name("get.match.rank");
        Route::get('rank/standings/{season}', 'MatchController@rankData')
            ->where('season', '[0-9]+')
            ->name("get.match.rank.data");
    });


    Route::group([
        'middleware' => ["user"],
        "prefix" => "/",
    ], function () {
        Route::get('cart', 'SellController@cart')->name("get.sell.cart");
        Route::post('insert-cart', 'SellController@insertCart')->name("post.sell.insertCart");
        Route::post('update-cart', 'SellController@updateCart')->name("post.sell.updateCart");
        Route::get('order', 'SellController@order')->name("get.sell.order");
        Route::get('checkout', 'SellController@checkout')->name("get.sell.checkout");
        Route::post('checkout', 'SellController@payment')->name("post.sell.payment");
        Route::get('order/{id}/momo', 'SellController@momoPayment')
            ->where('id', '[0-9]+')
            ->name('get.sell.momo');
        Route::post('order/{id}/momo/back', 'SellController@cancelMomoPayment')
            ->where('id', '[0-9]+')
            ->name('post.sell.momo.back');
    });
});
