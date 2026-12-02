<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Accounts\Models\Enums\AdminEnum;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard("admin")->user();
        if (empty($user)) {
            toastr()->warning('Vui lòng đăng nhập bằng tài khoản quản trị để tiếp tục.', 'Yêu cầu đăng nhập');
            $response = redirect()->route("get.auth.login");
        } else {
            $response = $next($request);
        }

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
