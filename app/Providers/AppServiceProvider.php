<?php

namespace App\Providers;

use App\Support\SiteLocale;
use Dinhthang\GoogleDriveUpload\GoogleDriveUploadServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // The shared storefront and admin layouts render the flash messages.
        config(['flasher.auto_render' => false, 'flasher.auto_translate' => false]);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->register(GoogleDriveUploadServiceProvider::class);
        Paginator::useBootstrap();
        URL::formatPathUsing(\Closure::fromCallable([SiteLocale::class, 'formatRoutePath']));
    }
}
