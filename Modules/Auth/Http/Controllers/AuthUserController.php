<?php

namespace Modules\Auth\Http\Controllers;

use App\Mail\EmailForgetPassword;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\AuthService;
use Modules\Base\Libs\SeoToolLib;
use Modules\Auth\Http\Requests\LoginUserRequest;
use Modules\Products\Models\BLogs;
class AuthUserController extends Controller
{
    private $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function vLogin(Request $request)
    {
        return view('auth::user.login', ['articleSlug' => $this->loginArticleSlug($request)]);
    }
    public function pLogin(LoginUserRequest $request)
    {
        $remember   = $request->has("remember");

        $statusLogin = Auth::guard("user")->attempt($request->validated(), $remember);

        if ($statusLogin){
            toastr()->success(site_t('Đăng nhập thành công'),site_t('Thông báo'));

            $article = $this->loginArticleSlug($request);
            $slug = $article !== null ? BLogs::published()->where('slug', $article)->value('slug') : null;
            if ($slug !== null) {
                return redirect(route('get.blog.detail', $slug) . '#comments');
            }

            return redirect()->route("get.sell.index");
        }
        toastr()->error(site_t('Tên tài khoản hoặc mật khẩu không chính xác.'), site_t('Đăng nhập thất bại'));

        return redirect()->back()->withInput($request->only('name', 'remember'));
    }

    private function loginArticleSlug(Request $request): ?string
    {
        $slug = $request->query('article');

        return is_string($slug) && mb_strlen($slug) <= 255 && $slug !== '' ? $slug : null;
    }
    public function vRegister()
    {
        return view('auth::user.register');
    }

    public function pRegister(RegisterRequest $request)
    {
        $reponse = $this->authService->register($request);

        if ($reponse) {
            toastr()->success(site_t('Đăng ký tài khoản thành công'),site_t('Thông báo'));

            return redirect()->route("get.auth_user.login");
        }
        toastr()->error(site_t('Đăng ký tài khoản thất bại'),site_t('Thông báo'));

        return redirect()->back()->withInput();
    }
    public function vForgetPassword()
    {
        return view('auth::user.forget_password');
    }
    public function pForgetPassword(Request $request)
    {
        $email = $request->email;

        $user = DB::table("users")
            ->where("email", $email)
            ->first();

        if (!$user) {
            toastr()->error(site_t('Tài khoản email chưa tồn tại trên hệ thống'),site_t('Thất bại'));
            return redirect()->back()->withInput();
        }

        $newPassword        = Str::random(8);
        $data["password"]   = bcrypt($newPassword);

        $reponse = DB::table("users")
            ->where("email", $email)
            ->update($data);

        if ($reponse){
            $emailData = [
                'nameMail' => site_t('Lấy lại mật khẩu'),
                'name' => $user->full_name,
                'password' => $newPassword,
                'account' => $user->name,
            ];

            Mail::to($email)->send(new EmailForgetPassword($emailData));
        }

        toastr()->success(site_t('Mật khẩu mới đã được gửi tới email:'). $email, site_t('Thành công'));

        return view('auth::user.forget_password');
    }

    public function logout()
    {
        Auth::guard("user")->logout();

        return redirect()->route("get.sell.index");
    }
}
