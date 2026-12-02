<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Sell\Http\Controllers\SellController;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class MomoCheckoutReturnTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('number_phone');
            $table->string('address');
            $table->string('payment');
            $table->text('product_json');
            $table->integer('status');
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('amount');
        });
        Schema::create('carts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('product_id');
            $table->integer('amount');
            $table->timestamps();
        });

        DB::table('products')->insert(['id' => 3, 'amount' => 4]);
        DB::table('orders')->insert([
            'id' => 11,
            'name' => 'Khách hàng',
            'number_phone' => '0835787300',
            'address' => 'Nam Định',
            'payment' => 'MoMo',
            'product_json' => json_encode([['user_id' => 7, 'id' => 3, 'amount' => 2]]),
            'status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_returning_before_payment_restores_cart_and_stock_once(): void
    {
        $this->signInAs(7);
        $response = app(SellController::class)->cancelMomoPayment(11);

        $this->assertSame(route('get.sell.checkout'), $response->getTargetUrl());
        $this->assertSame('Khách hàng', session()->get('_old_input.name'));
        $this->assertSame('MoMo', session()->get('_old_input.payment'));
        $this->assertSame(-1, (int) DB::table('orders')->where('id', 11)->value('status'));
        $this->assertSame(6, (int) DB::table('products')->where('id', 3)->value('amount'));
        $this->assertSame(2, (int) DB::table('carts')->where('user_id', 7)->where('product_id', 3)->value('amount'));

        try {
            app(SellController::class)->cancelMomoPayment(11);
            $this->fail('A cancelled order must not be restored twice.');
        } catch (NotFoundHttpException $exception) {
            $this->assertSame(6, (int) DB::table('products')->where('id', 3)->value('amount'));
            $this->assertSame(2, (int) DB::table('carts')->where('user_id', 7)->where('product_id', 3)->value('amount'));
        }
    }

    public function test_another_user_cannot_restore_the_order(): void
    {
        $this->signInAs(8);
        $this->expectException(NotFoundHttpException::class);
        app(SellController::class)->cancelMomoPayment(11);
    }

    public function test_confirmed_order_cannot_be_returned_to_checkout(): void
    {
        DB::table('orders')->where('id', 11)->update(['status' => 1]);
        $this->signInAs(7);
        $this->expectException(NotFoundHttpException::class);
        app(SellController::class)->cancelMomoPayment(11);
    }

    public function test_return_merges_with_an_existing_cart_item(): void
    {
        DB::table('carts')->insert(['user_id' => 7, 'product_id' => 3, 'amount' => 1]);
        $this->signInAs(7);
        app(SellController::class)->cancelMomoPayment(11);

        $this->assertSame(3, (int) DB::table('carts')->where('user_id', 7)->where('product_id', 3)->value('amount'));
        $this->assertSame(6, (int) DB::table('products')->where('id', 3)->value('amount'));
    }

    private function signInAs(int $id): void
    {
        $user = new User();
        $user->id = $id;
        auth()->guard('user')->setUser($user);
    }
}
