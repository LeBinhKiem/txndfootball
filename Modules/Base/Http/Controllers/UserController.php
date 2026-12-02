<?php

namespace Modules\Base\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Accounts\Http\Services\UserService;
use Modules\Base\Http\Traits\FilterBuilderTrait;

class UserController extends Controller
{
    private $userService;
    use FilterBuilderTrait;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function detail($name = "")
    {
        if (empty($name)) {
            $name = get_user()["name"];
        }

        $dataView = $this->userService->getDataDetail($name);

        return response()->view('base::pages.user.user_detail', $dataView)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function vChangePassword()
    {
        return response()->view('base::pages.user.user_change_password')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function update(Request $request)
    {
        $user = get_user();
        $emailChanges = $request->input('email') !== $user->email;
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'number_phone' => ['nullable', 'string', 'max:255'],
            'short_desc' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'current_password' => $emailChanges ? ['bail', 'required', 'string', 'current_password:user'] : ['exclude'],
        ], [
            'full_name.required' => site_t('Bạn phải nhập họ tên'),
            'email.required' => site_t('Bạn phải nhập Email'),
            'email.email' => site_t('Nhập địa chỉ email hợp lệ.'),
            'email.unique' => site_t('Email đã được sử dụng'),
            'logo.image' => site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.'),
            'logo.mimes' => site_t('Chọn ảnh JPG, PNG, GIF hoặc WebP.'),
            'logo.max' => site_t('Ảnh đại diện tối đa 2 MB.'),
            'current_password.required' => site_t('Nhập mật khẩu hiện tại để thay đổi email.'),
            'current_password.current_password' => site_t('Mật khẩu cũ không trùng khớp'),
        ]);

        unset($data['current_password']);
        if ($emailChanges) {
            $data['email_verified_at'] = null;
        } else {
            unset($data['email']);
        }

        $updated = $this->userService->updateUser($data);

        if ($updated) {
            toastr()->success(site_t('Cập nhật thành công'), site_t('Thành công'));
        } else {
            toastr()->error(site_t('Cập nhật thất bại'), site_t('Thất bại'));
        }

        return redirect()->route('get.user.profile');
    }

    public function pChangePassword(Request $request)
    {
        $data = $request->validate([
            'old_password' => ['bail', 'required', 'string', 'current_password:user'],
            'new_password' => ['required', 'string', 'min:8'],
            'new_password_again' => ['required', 'string', 'same:new_password'],
        ], [
            'old_password.required' => site_t('Bạn phải nhập mật khẩu cũ'),
            'old_password.current_password' => site_t('Mật khẩu cũ không trùng khớp'),
            'new_password.required' => site_t('Bạn phải nhập mật khẩu mới'),
            'new_password.min' => site_t('Mật khẩu ít nhất 8 kí tự'),
            'new_password_again.required' => site_t('Bạn phải nhập đúng mật khẩu mới'),
            'new_password_again.same' => site_t('Bạn phải nhập đúng mật khẩu mới'),
        ]);

        if ($this->userService->updatePassword($data['new_password'])) {
            toastr()->success(site_t('Cập nhật mật khẩu thành công'), site_t('Thành công'));
        } else {
            return redirect()->route('get.user.change_password')->withErrors([
                'old_password' => site_t('Mật khẩu cũ không trùng khớp'),
            ]);
        }

        return redirect()->route('get.user.change_password');
    }

    public function viewLocked()
    {
        $user = $this->userService->findByID(get_user_id());
        if (!$user) {
            return redirect()->route('get.auth_user.login');
        }
        if ($user->status == 1) {
            return redirect()->route("get.sell.index");
        }

        $reasonLock = DB::table("reasons_lock_user")
            ->where("user_id", $user->id)
            ->orderBy("updated_at", "desc")
            ->first();

        $viewData = [
            "reasonLock" => $reasonLock,
        ];

        return view('auth::user.lock')->with($viewData);
    }
}
