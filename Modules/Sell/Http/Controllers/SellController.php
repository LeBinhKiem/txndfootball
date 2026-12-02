<?php

namespace Modules\Sell\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Base\Http\Controllers\VoteController;
use Modules\Base\Http\Traits\FilterBuilderTrait;
use Modules\Base\Http\Traits\FilterScopeTrait;
use Modules\Base\Http\Traits\ReponseTrait;
use Modules\Products\Enums\ProductEnum;
use Modules\Products\Enums\OrderEnum;
use Modules\Products\Models\Carts;
use Modules\Products\Models\Orders;
use Modules\Products\Models\Products;
use Modules\Sell\Http\Requests\PaymentRequest;
use Modules\Sell\Services\MomoQrService;
use Yoeunes\Toastr\Facades\Toastr;
use Modules\Sell\Services\cateServ;

class SellController extends Controller
{
    private $cateServ;
    use FilterBuilderTrait;
    use FilterScopeTrait;
    use ReponseTrait;

    public function __construct(cateServ $cateServ)
    {
        $this->cateServ = $cateServ;
    }

    public function detail($id)
    {
        abort_unless(ctype_digit((string) $id), 404);

        $item = Products::with("category")
            ->where("id", $id)
            ->where("status", ProductEnum::STATUS_ACTIVE)
            ->firstOrFail();

        $productsOther = Products::with("category")
            ->where("id", "!=", $item->id)
            ->where("status", ProductEnum::STATUS_ACTIVE)
            ->where("category_id", $item->category_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $vote = app(VoteController::class)->getDataVote(class_basename(Products::class), $item->id);
        $user = get_user();
        $canReview = $user && $user->status != 0 && !$vote['current']
            && Orders::hasSuccessfulPurchase((int) $user->id, (int) $item->id);

        $viewData = [
            "item"          => $item,
            "vote"          => $vote,
            "canReview"     => $canReview,
            "productsOther" => $productsOther,
        ];
        return view("sell::pages.detail")->with($viewData);
    }

    public function cart()
    {
        $items = Carts::with('product')->where('user_id', get_user_id())->get()->map(function (Carts $cart) {
            $product = $cart->product;
            $quantity = (int) $cart->amount;
            $unitPrice = $product ? (int) round($product->price * (100 - $product->percent_sale) / 100) : 0;
            $stock = $product && (int) $product->status === ProductEnum::STATUS_ACTIVE && $unitPrice > 0
                ? max(0, (int) $product->amount) : 0;

            return [
                'id' => (int) $cart->product_id,
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'stock' => $stock,
                'subtotal' => $stock > 0 ? $unitPrice * max(0, $quantity) : 0,
                'valid' => $quantity >= 1 && $quantity <= $stock,
            ];
        });

        return response()->view('sell::pages.cart', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
            'needsReview' => $items->contains('valid', false),
        ])->header('X-Robots-Tag', 'noindex, nofollow');
    }
    public function order()
    {
        $items = DB::table("orders")
        ->whereRaw('JSON_CONTAINS(product_json, \'{"user_id": ' . get_user_id() . '}\')')
        ->orderBy("created_at", "desc");

        $items = $this->scopeFilter($items);
        $items = $items->paginate(10);
        
        $viewData = [
            "items" => $items,
        ];
        return view("sell::pages.order")->with($viewData);
    }

    public function search(Request $request)
    {
        $nameInput = $request->query('name', '');
        $categoryInput = $request->query('category_id', '');
        $sortInput = $request->query('sort', 'newest');
        $name = is_string($nameInput) ? trim($nameInput) : '';
        $categoryId = is_string($categoryInput) && ctype_digit($categoryInput) && (int) $categoryInput > 0
            ? (int) $categoryInput : null;
        $sort = is_string($sortInput) && in_array($sortInput, ['newest', 'oldest', 'price_asc', 'price_desc'], true)
            ? $sortInput : 'newest';

        $items = Products::with('category')->where('status', ProductEnum::STATUS_ACTIVE);
        if ($name !== '') {
            $items->where('name', 'like', '%' . $name . '%');
        }
        if ($categoryId !== null) {
            $items->where('category_id', $categoryId);
        } elseif ($categoryInput !== '' && $categoryInput !== null) {
            $items->whereRaw('1 = 0');
        }

        switch ($sort) {
            case 'oldest':
                $items->orderBy('created_at', 'asc');
                break;
            case 'price_asc':
                $items->orderByRaw('price * (100 - percent_sale) / 100 asc');
                break;
            case 'price_desc':
                $items->orderByRaw('price * (100 - percent_sale) / 100 desc');
                break;
            default:
                $items->orderBy('created_at', 'desc');
        }
        $items->orderBy('id', 'desc');

        $items = $items->paginate(12);
        $categories = DB::table('categories')->where('status', 1)->orderBy('name')->get();
        $filterQuery = array_filter([
            'name' => $name,
            'category_id' => $categoryId,
            'sort' => $sort !== 'newest' ? $sort : null,
        ], static function ($value) { return $value !== null && $value !== ''; });
        $viewData = [
            "categories" => $categories,
            "filters"    => ['name' => $name, 'category_id' => $categoryId, 'sort' => $sort],
            "filterQuery" => $filterQuery,
            "hasFilters" => $name !== '' || ($categoryInput !== '' && $categoryInput !== null)
                || ($sortInput !== 'newest' && $sortInput !== '' && $sortInput !== null),
            "items"      => $items,
        ];

        return view("sell::pages.search")->with($viewData);
    }

    public function insertCart(Request $request)
    {
        $data   = $request->except("_token");
        $userID = get_user_id();

        if (!$userID) {
            toastr()->warning(site_t('Bạn phải đăng nhập nếu muốn thêm giỏ hàng'), site_t('Cảnh báo'));
            return redirect()->back();
        }

        $exist = DB::table("carts")
            ->where("user_id", $userID)
            ->where("product_id", $data["product_id"])
            ->first();

        if ($exist) {
            toastr()->warning(site_t('Sản phẩm đã có trong giỏ hàng'), site_t('Cảnh báo'));
            return redirect()->back();
        }

        $data["user_id"]    = $userID;
        $data["created_at"] = now()->toDateTimeString();
        $data["updated_at"] = now()->toDateTimeString();
        $response           = DB::table("carts")->insert($data);

        if ($response) {
            toastr()->success(site_t('Sản phẩm đã được thêm vào giỏ hàng của bạn.'), site_t('Đã cập nhật giỏ hàng'));
        } else {
            toastr()->error(site_t('Không thể thêm sản phẩm vào giỏ hàng. Vui lòng thử lại.'));
        }

        return redirect()->back();
    }

    public function updateCart(Request $request)
    {
        $userId = get_user_id();
        abort_unless($userId, 401);

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'type' => ['nullable', 'in:update,remove'],
            'amount' => ['exclude_unless:type,update', 'required', 'integer', 'min:1'],
        ]);

        $cart = DB::table('carts')->where('user_id', $userId)->where('product_id', $data['product_id']);
        if (($data['type'] ?? 'remove') === 'remove') {
            return $cart->delete() ? $this->reponseSucess() : $this->reponseError();
        }

        return DB::transaction(function () use ($cart, $data) {
            if (!$cart->lockForUpdate()->first()) {
                return $this->reponseError();
            }

            $product = DB::table('products')->where('id', $data['product_id'])->lockForUpdate()->first();
            if (!$product || (int) $product->status !== ProductEnum::STATUS_ACTIVE || $product->amount < $data['amount']) {
                return $this->reponseError(site_t('Số lượng trong kho đã thay đổi. Vui lòng tải lại giỏ hàng.'));
            }

            $cart->update(['amount' => $data['amount'], 'updated_at' => now()]);

            return $this->reponseSucess();
        });
    }
    public function checkout(Request $request)
    {
        $carts = Carts::with("product")->where("user_id", get_user_id())->get();
        if (!$carts) {
            abort(404);
        }

        $viewData = [
            "carts" => $carts,
            "user"  => get_user(),
        ];

        return view("sell::pages.checkout")->with($viewData);
    }
    public function payment(PaymentRequest $request)
    {
        $userId = (int) get_user_id();
        if (!$userId) {
            abort(404);
        }

        $orderId = DB::transaction(function () use ($request, $userId) {
            $carts = DB::table('carts')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->get();

            if ($carts->isEmpty()) {
                throw ValidationException::withMessages(['cart' => site_t('Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi đặt hàng.')]);
            }

            $products = [];
            $total = 0;
            foreach ($carts as $cart) {
                $product = DB::table('products')
                    ->where('id', $cart->product_id)
                    ->lockForUpdate()
                    ->first();
                $amount = (int) $cart->amount;

                if (!$product || $product->status != ProductEnum::STATUS_ACTIVE || $amount < 1 || $amount > $product->amount) {
                    throw ValidationException::withMessages(['cart' => site_t('Một sản phẩm đã hết hàng hoặc không còn bán. Vui lòng kiểm tra lại giỏ hàng.')]);
                }

                $unitPrice = (int) round($product->price * (100 - $product->percent_sale) / 100);
                if ($unitPrice <= 0) {
                    throw ValidationException::withMessages(['cart' => site_t('Giá sản phẩm không hợp lệ. Vui lòng kiểm tra lại giỏ hàng.')]);
                }
                $products[] = [
                    'user_id' => $userId,
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $unitPrice,
                    'image' => $product->image,
                    'amount' => $amount,
                ];
                $total += $unitPrice * $amount;
            }

            if ($total <= 0 || $total > 2147483647) {
                throw ValidationException::withMessages(['cart' => site_t('Đơn hàng không có số tiền hợp lệ. Vui lòng kiểm tra lại giỏ hàng.')]);
            }

            $now = now()->toDateTimeString();
            $orderId = DB::table('orders')->insertGetId([
                'name' => $request->input('name'),
                'number_phone' => $request->input('number_phone'),
                'address' => $request->input('address'),
                'payment' => $request->input('payment'),
                'product_json' => json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'total' => $total,
                'status' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($products as $product) {
                DB::table('products')
                    ->where('id', $product['id'])
                    ->decrement('amount', $product['amount']);
            }
            DB::table('carts')->where('user_id', $userId)->delete();

            return $orderId;
        });

        if ($request->input('payment') === 'MoMo') {
            return redirect()->route('get.sell.momo', $orderId);
        }

        Toastr::success(site_t('Đặt đơn hàng thành công'), site_t('Thành công'));
        return redirect()->route('get.sell.order');
    }

    public function momoPayment($id)
    {
        $userId = (int) get_user_id();
        if (!$userId) {
            abort(404);
        }

        $order = DB::table('orders')
            ->where('id', $id)
            ->where('payment', 'MoMo')
            ->first();

        if (!$order || !in_array((int) $order->status, [0, 1], true)) {
            abort(404);
        }
        $this->momoOrderProductsForUser($order, $userId);

        $reference = MomoQrService::reference((int) $order->id);
        $qrPayload = MomoQrService::payload((int) $order->id, (int) $order->total);

        return view('sell::pages.momo', compact('order', 'reference', 'qrPayload'));
    }

    public function cancelMomoPayment($id)
    {
        $userId = (int) get_user_id();
        if (!$userId) {
            abort(404);
        }

        $order = DB::transaction(function () use ($id, $userId) {
            $order = DB::table('orders')
                ->where('id', $id)
                ->where('payment', 'MoMo')
                ->lockForUpdate()
                ->first();

            if (!$order || (int) $order->status !== OrderEnum::WAITING_CONFIRM) {
                abort(404);
            }

            $products = $this->momoOrderProductsForUser($order, $userId);

            foreach ($products as $product) {
                $productId = (int) ($product['id'] ?? 0);
                $amount = (int) ($product['amount'] ?? 0);
                if (!DB::table('products')->where('id', $productId)->lockForUpdate()->first(['id'])) {
                    abort(404);
                }
            }

            $now = now()->toDateTimeString();
            DB::table('orders')->where('id', $order->id)->update([
                'status' => OrderEnum::CANCEL,
                'updated_at' => $now,
            ]);

            foreach ($products as $product) {
                $productId = (int) $product['id'];
                $amount = (int) $product['amount'];
                DB::table('products')->where('id', $productId)->increment('amount', $amount);

                $cart = DB::table('carts')
                    ->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();
                if ($cart) {
                    DB::table('carts')->where('id', $cart->id)->update([
                        'amount' => $cart->amount + $amount,
                        'updated_at' => $now,
                    ]);
                } else {
                    DB::table('carts')->insert([
                        'user_id' => $userId,
                        'product_id' => $productId,
                        'amount' => $amount,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            return $order;
        });

        return redirect()->route('get.sell.checkout')->withInput([
            'name' => $order->name,
            'number_phone' => $order->number_phone,
            'address' => $order->address,
            'payment' => 'MoMo',
        ]);
    }

    private function momoOrderProductsForUser($order, int $userId): array
    {
        $products = json_decode($order->product_json, true);
        if (!is_array($products) || count($products) === 0) {
            abort(404);
        }
        foreach ($products as $product) {
            if (!is_array($product)
                || (int) ($product['user_id'] ?? 0) !== $userId
                || (int) ($product['id'] ?? 0) < 1
                || (int) ($product['amount'] ?? 0) < 1) {
                abort(404);
            }
        }
        return $products;
    }
}
