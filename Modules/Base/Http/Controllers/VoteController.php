<?php

namespace Modules\Base\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Base\Http\Requests\VoteRequest;
use Modules\Base\Models\Votes;
use Modules\Products\Enums\ProductEnum;
use Modules\Products\Models\Orders;
use Modules\Products\Models\Products;

class VoteController extends Controller
{
    public function vote(VoteRequest $request)
    {
        $data = $request->validated();
        $userId = (int) get_user_id();
        $productId = (int) $data['model_id'];

        $created = DB::transaction(function () use ($data, $userId, $productId) {
            $product = Products::where('status', ProductEnum::STATUS_ACTIVE)
                ->lockForUpdate()->findOrFail($productId);
            abort_unless(Orders::hasSuccessfulPurchase($userId, $productId), 403,
                site_t('Bạn chỉ có thể đánh giá sản phẩm đã mua trong đơn hàng có trạng thái Thành công.'));

            if (DB::table('votes')->where('model', $data['model'])->where('model_id', $productId)
                ->where('user_id', $userId)->exists()) {
                return false;
            }

            DB::table('votes')->insert($data + [
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->updateProductRating($product->id);

            return true;
        });

        if ($created) {
            toastr()->success(site_t('Đánh giá thành công'), site_t('Thành công'));
        } else {
            toastr()->warning(site_t('Bạn đã đánh giá sản phẩm này.'), site_t('Cảnh báo'));
        }

        return redirect(route('get.sell.detail', $productId) . '#reviews');
    }

    public function getDataVote($model, $modelId): array
    {
        $reviews = Votes::where('model', $model)->where('model_id', $modelId);
        $userId = get_user_id();
        $current = $userId ? (clone $reviews)->with('user')->where('user_id', $userId)->first() : null;

        $reviews->whereBetween('star', [1, 5]);
        $counts = (clone $reviews)->selectRaw('star, count(*) as total')->groupBy('star')->pluck('total', 'star');
        $total = (int) $counts->sum();
        $average = $total
            ? round($counts->map(static fn ($count, $stars) => $stars * $count)->sum() / $total, 1)
            : null;

        return [
            'current' => $current,
            'list' => $reviews->with('user')->orderByDesc('id')->paginate(5)->fragment('reviews'),
            'counts' => $counts,
            'total' => $total,
            'average' => $average,
            'model' => $model,
            'model_id' => $modelId,
        ];
    }

    public function delete(Request $request)
    {
        $data = $request->validate(VoteRequest::targetRules());
        $userId = get_user_id();
        $productId = (int) $data['model_id'];

        $deleted = DB::transaction(function () use ($data, $userId, $productId) {
            $product = Products::lockForUpdate()->findOrFail($productId);
            $deleted = DB::table('votes')->where('model', $data['model'])->where('model_id', $productId)
                ->where('user_id', $userId)->delete();

            if ($deleted) {
                $this->updateProductRating($product->id);
            }

            return $deleted;
        });

        if ($deleted) {
            toastr()->success(site_t('Xóa đánh giá thành công'), site_t('Thành công'));
        } else {
            toastr()->warning(site_t('Xóa đánh giá thất bại'), site_t('Thất bại'));
        }

        return redirect(route('get.sell.detail', $productId) . '#reviews');
    }

    private function updateProductRating(int $productId): void
    {
        $average = DB::table('votes')->where('model', class_basename(Products::class))
            ->where('model_id', $productId)->whereBetween('star', [1, 5])->avg('star');

        DB::table('products')->where('id', $productId)
            ->update(['vote' => (int) floor($average ?? 0)]);
    }
}
