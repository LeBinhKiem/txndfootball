<?php

namespace Modules\Base\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Modules\Base\Models\MemberNotification;

class MemberNotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = get_user_id();
        $filter = in_array($request->query('filter'), ['read', 'unread'], true) ? $request->query('filter') : 'all';
        $inbox = MemberNotification::forMember($userId);
        $unread = (clone $inbox)->unreadFor($userId)->count();
        if ($filter === 'unread') {
            $inbox->unreadFor($userId);
        } elseif ($filter === 'read') {
            $inbox->readFor($userId);
        }
        $filterQuery = $filter === 'all' ? [] : ['filter' => $filter];
        $notifications = $inbox->withPreview()->latest('id')->paginate(15)->appends($filterQuery);
        if ($notifications->currentPage() > $notifications->lastPage()) {
            $page = $notifications->lastPage();

            return redirect()->route('get.user.notifications', $filterQuery + ($page > 1 ? ['page' => $page] : []));
        }

        $readIds = $this->readIds($userId, $notifications->pluck('id'));

        return response()->view('base::pages.user.notifications', compact('notifications', 'unread', 'readIds', 'filter'))
            ->header('X-Robots-Tag', 'noindex, nofollow')->header('Cache-Control', 'private, no-store');
    }

    public function recent()
    {
        $userId = get_user_id();
        $notifications = MemberNotification::forMember($userId)->withPreview()->latest('id')->limit(7)->get();
        $readIds = $this->readIds($userId, $notifications->pluck('id'));

        return response()->view('base::pages.user.includes.recent_notifications', compact('notifications', 'readIds'))
            ->header('X-Robots-Tag', 'noindex, nofollow')->header('Cache-Control', 'private, no-store');
    }

    private function readIds(int $userId, Collection $ids): Collection
    {
        return MemberNotification::reads($userId)->whereIn('notification_id', $ids)
            ->pluck('notification_id')->flip();
    }

    public function unread()
    {
        $userId = get_user_id();
        $count = MemberNotification::forMember($userId)->unreadFor($userId)->count();

        return response()->json(['count' => $count])->header('Cache-Control', 'private, no-store');
    }

    public function open($id)
    {
        $userId = get_user_id();
        $notification = MemberNotification::forMember($userId)->findOrFail($id);
        MemberNotification::markRead($userId, collect([$notification->id]));

        return redirect($notification->destination() ?? route('get.user.notifications'));
    }

    public function manage(Request $request)
    {
        $data = $request->validate([
            'action' => ['required', 'in:read,unread,delete'],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'filter' => ['nullable', 'in:read,unread'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'ids.required' => site_t('Chọn ít nhất một thông báo.'),
        ]);

        $userId = get_user_id();
        $ids = MemberNotification::forMember($userId)->whereIn('id', $data['ids'])->pluck('id');
        if ($ids->isNotEmpty()) {
            switch ($data['action']) {
                case 'read':
                    MemberNotification::markRead($userId, $ids);
                    toastr()->success(site_t('Đã đánh dấu thông báo là đã đọc.'));
                    break;
                case 'unread':
                    MemberNotification::reads($userId)->whereIn('notification_id', $ids)->delete();
                    toastr()->success(site_t('Đã đánh dấu thông báo là chưa đọc.'));
                    break;
                case 'delete':
                    MemberNotification::dismiss($userId, $ids);
                    toastr()->success(site_t('Đã xóa thông báo đã chọn.'));
                    break;
            }
        }

        return redirect()->route('get.user.notifications', array_intersect_key($data, array_flip(['filter', 'page'])));
    }

    public function readAll(Request $request)
    {
        $data = $request->validate(['filter' => ['nullable', 'in:read,unread']]);
        $userId = get_user_id();
        $inbox = MemberNotification::forMember($userId)->unreadFor($userId);
        $latestId = (clone $inbox)->max('id') ?? 0;
        $inbox->where('id', '<=', $latestId)->select('id')->chunkById(500, static function ($notifications) use ($userId) {
            MemberNotification::markRead($userId, $notifications->pluck('id'));
        });

        return redirect()->route('get.user.notifications', $data);
    }
}
