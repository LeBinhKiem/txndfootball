<?php
use App\Support\SiteLocale;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/products/blog')->middleware(['admin', 'site.locale'])->name('admin.comments.')->group(function () {
    Route::post('{blog_id}/comments', 'CommentController@comment')->whereNumber('blog_id')
        ->middleware('throttle:article-comments')->name('store');
    Route::patch('comments/{id}', 'CommentController@update')->whereNumber('id')->name('update');
    Route::delete('comments/{id}', 'CommentController@destroy')->whereNumber('id')->name('destroy');
});

Route::group([
    'middleware' => ["web", "admin"],
    "prefix" => "admin/",
],
    function () {
        Route::get('/', 'DashboardController@index')->name("get.home.index");
});

Route::group([
    'middleware' => ["web", "admin"],
    "namespace" => "Api",
    "prefix" => "admin/api",
],function () {
    Route::post('/upload', 'FileApiController@upload')->name("api.file.upload");
});

SiteLocale::routes(function () {
    Route::get('locked', 'UserController@viewLocked')->name("get.user.viewLocked");
    Route::get('comment/{id}/attachment', 'CommentController@attachment')->whereNumber('id')->name('get.comments.attachment');

    Route::group([
        'middleware' => ["user"],
        "prefix" => "/",
    ], function () {
        Route::group([
            "prefix" => "vote",
        ], function () {
            Route::post("/", 'VoteController@vote')->name("post.vote.vote");
            Route::post('delete', 'VoteController@delete')->name("post.vote.delete");
        });

        Route::group([
            "prefix" => "comment",
        ], function () {
            Route::post('/{blog_id}', 'CommentController@comment')->whereNumber('blog_id')
                ->middleware('throttle:article-comments')->name('post.comment.comment');
            Route::patch('/{id}', 'CommentController@update')->whereNumber('id')->name('patch.comments.update');
            Route::delete('/{id}', 'CommentController@destroy')->whereNumber('id')->name('delete.comments.destroy');
            Route::put('/{id}/reaction', 'CommentController@react')->whereNumber('id')
                ->middleware('throttle:60,1')->name('put.comments.reaction');
        });

        Route::group([
            "prefix" => "setting",
        ],
            function () {
                Route::get('my-profile', 'UserController@detail')->name("get.user.profile");
            });

        Route::post('updateUser', 'UserController@update')->name("get.user.update_user");
        Route::get('change-password', 'UserController@vChangePassword')->name("get.user.change_password");
        Route::post('change-password', 'UserController@pChangePassword')->name("post.user.change_password");

        Route::get('notifications', 'MemberNotificationController@index')->name('get.user.notifications');
        Route::get('notifications/recent', 'MemberNotificationController@recent')->name('get.user.notifications.recent');
        Route::get('notifications/unread', 'MemberNotificationController@unread')->name('get.user.notifications.unread');
        Route::post('notifications/manage', 'MemberNotificationController@manage')->name('post.user.notifications.manage');
        Route::post('notifications/read-all', 'MemberNotificationController@readAll')->name('post.user.notifications.read_all');
        Route::post('notifications/{id}/open', 'MemberNotificationController@open')->whereNumber('id')->name('post.user.notifications.open');
    });
});
