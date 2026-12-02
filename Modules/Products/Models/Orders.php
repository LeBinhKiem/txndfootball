<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Products\Enums\OrderEnum;

class Orders extends Model
{
    protected $table = "orders";

    public static function hasSuccessfulPurchase(int $userId, int $productId): bool
    {
        if ($userId < 1) {
            return false;
        }

        $orders = static::query()
            ->where('status', OrderEnum::SUCCESS)
            ->select(['id', 'product_json'])
            ->lazyByIdDesc(200);

        foreach ($orders as $order) {
            $lines = json_decode((string) $order->product_json, true);
            foreach (is_array($lines) ? $lines : [] as $line) {
                if (is_array($line)
                    && in_array($line['user_id'] ?? null, [$userId, (string) $userId], true)
                    && in_array($line['id'] ?? null, [$productId, (string) $productId], true)
                    && filter_var($line['amount'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false) {
                    return true;
                }
            }
        }

        return false;
    }
}
