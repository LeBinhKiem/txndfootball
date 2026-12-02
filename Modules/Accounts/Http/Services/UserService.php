<?php

namespace Modules\Accounts\Http\Services;

use Dinhthang\FileUploader\Services\FileUploaderService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Accounts\Models\Users;
use Modules\Base\Http\Services\BaseService;

class UserService extends BaseService
{
    protected $modelName = "users";

    public function getAllWith($filters = [], $orders = [], $limit = 20)
    {
        $data = Users::with("reasonLock");
        $data = $this->scopeFilterAndSort($data, $filters, $orders);
        $data = $data->paginate($limit);

        return $data;
    }

    public function getDataDetail($name)
    {
        $user = DB::table("users")
            ->where("name", $name)
            ->first();

        if (!$user) {
            abort(404);
        }

        $userCurrent = get_user();

        if ($user->name == $userCurrent->name) {
            $user->isOwn = true;
        } else {
            $user->isOwn = false;
        }

        $data = [
            "user" => $user
        ];

        return $data;
    }

    public function updateUser(array $data): bool
    {
        $user = get_user();

        if (isset($data['logo'])) {
            $logo = FileUploaderService::getInstance()->uploadOnlyFile($data['logo'])->getUrlFileUpload()['data'];
            if (!$logo) {
                return false;
            }
            $data['logo'] = $logo;
        } else {
            unset($data['logo']);
        }
        $data['updated_at'] = now();

        $query = DB::table('users')->where('id', $user->id);
        if (isset($data['email'])) {
            return $query->where('password', $user->password)->update($data) > 0;
        }

        $query->update($data);

        return true;
    }

    public function updatePassword(string $newPassword): bool
    {
        $user = get_user();

        return DB::table('users')
            ->where('id', $user->id)
            ->where('password', $user->password)
            ->update(['password' => Hash::make($newPassword)]) > 0;
    }
}
