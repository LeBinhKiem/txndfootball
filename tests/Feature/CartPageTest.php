<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CartPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cache.default' => 'array',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
        ]);
        DB::purge('sqlite');
        require_once module_path('Products', 'Database/Migrations/2024_06_08_100200_products.php');
        require_once module_path('Products', 'Database/Migrations/2024_06_08_160343_carts.php');
        (new \Products())->up();
        (new \Carts())->up();

        Cache::put('sell.site_info.v1', (object) ['logo' => '']);
        $this->actingAs((new User())->forceFill(['id' => 7, 'name' => 'Khách hàng', 'status' => 1]), 'user');
    }

    public function test_empty_cart_has_a_store_link_and_is_private(): void
    {
        $this->get('http://localhost/cart?source=menu')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<link rel="canonical" href="http://localhost/cart">', false)
            ->assertDontSee('rel="alternate"', false)
            ->assertSee('Không có sản phẩm trong giỏ hàng')
            ->assertSee('href="http://localhost/store"', false);
    }

    public function test_cart_renders_discounted_totals_and_localized_links_on_the_server(): void
    {
        $this->addProductToCart(1, 2);
        $this->addProductToCart(2, 1, 8);

        $this->get('http://localhost/cart')->assertOk()
            ->assertSee('180.010 VNĐ')
            ->assertSee('data-cart-checkout data-href="http://localhost/checkout"', false)
            ->assertDontSee('data-product-id="2"', false);

        $this->get('http://localhost/en/cart')->assertOk()
            ->assertSee('<link rel="canonical" href="http://localhost/en/cart">', false)
            ->assertSee('Order summary')
            ->assertSee('180,010 VND')
            ->assertSee('data-update-url="http://localhost/en/update-cart"', false);
    }

    public function test_cart_quantity_and_removal_confirm_only_saved_changes(): void
    {
        $this->addProductToCart(1, 1);
        DB::table('carts')->insert(['user_id' => 8, 'product_id' => 1, 'amount' => 1]);
        $update = 'http://localhost/update-cart';
        $item = ['product_id' => 1, 'type' => 'update'];

        $this->postJson($update, $item + ['amount' => 2])->assertOk()->assertJson(['status' => 1]);
        $this->postJson($update, $item + ['amount' => 2])->assertOk()->assertJson(['status' => 1]);
        $this->postJson($update, $item + ['amount' => 0])->assertStatus(422)->assertJsonValidationErrors('amount');
        $this->postJson($update, $item + ['amount' => 4])->assertOk()->assertJson(['status' => 0]);
        $this->assertDatabaseHas('carts', ['user_id' => 7, 'product_id' => 1, 'amount' => 2]);

        $this->postJson($update, ['product_id' => 1, 'type' => 'remove'])->assertOk()->assertJson(['status' => 1]);
        $this->assertDatabaseMissing('carts', ['user_id' => 7, 'product_id' => 1]);
        $this->assertDatabaseHas('carts', ['user_id' => 8, 'product_id' => 1, 'amount' => 1]);
    }

    public function test_cart_with_excess_quantity_or_unavailable_items_requires_review(): void
    {
        $this->addProductToCart(1, 5);
        $this->addProductToCart(2, 1, 7, 0);
        DB::table('carts')->insert(['user_id' => 7, 'product_id' => 999, 'amount' => 1]);

        $this->get('http://localhost/cart')->assertOk()
            ->assertSee('Cập nhật số lượng hoặc xóa sản phẩm không khả dụng để thanh toán.')
            ->assertSee('aria-disabled="true"', false)
            ->assertSee('data-product-id="999"', false);
    }

    private function addProductToCart(int $productId, int $quantity, int $userId = 7, int $stock = 3): void
    {
        DB::table('products')->insert([
            'id' => $productId,
            'name' => 'Áo đấu Thép Xanh Nam Định',
            'category_id' => 1,
            'price' => 100005,
            'percent_sale' => 10,
            'image' => '',
            'amount' => $stock,
            'status' => 1,
        ]);
        DB::table('carts')->insert(['user_id' => $userId, 'product_id' => $productId, 'amount' => $quantity]);
    }
}
