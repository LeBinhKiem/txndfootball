<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Products\Enums\OrderEnum;
use Modules\Products\Enums\ProductEnum;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    private const PRODUCT_URL = 'http://localhost/detail/23';
    private const VOTE_URL = 'http://localhost/vote';
    private const REVIEW = ['model' => 'Products', 'model_id' => 23, 'star' => 5];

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

        require_once database_path('migrations/2014_10_12_000000_create_users_table.php');
        require_once module_path('Base', 'Database/Migrations/2023_10_05_092548_create_votes.php');
        require_once module_path('Products', 'Database/Migrations/2024_06_04_221017_categories.php');
        require_once module_path('Products', 'Database/Migrations/2024_06_08_100200_products.php');
        require_once module_path('Products', 'Database/Migrations/2024_06_09_123415_orders.php');
        foreach ([new \CreateUsersTable(), new \CreateVotes(), new \Categories(), new \Products(), new \Orders()] as $migration) {
            $migration->up();
        }

        Cache::put('sell.site_info.v1', (object) ['logo' => '']);
        DB::table('categories')->insert(['id' => 1, 'name' => 'Bóng đá']);
        DB::table('products')->insert([
            'id' => 23,
            'category_id' => 1,
            'name' => 'Bóng đá số 5',
            'price' => 300000,
            'percent_sale' => 10,
            'amount' => 4,
            'image' => '/images/ball.webp',
            'description' => "Bóng tiêu chuẩn.\nBề mặt PU.",
            'status' => ProductEnum::STATUS_ACTIVE,
        ]);
    }

    public function test_product_metadata_and_availability_match_the_page(): void
    {
        $page = $this->get(self::PRODUCT_URL . '?source=menu')->assertOk()
            ->assertSee('<link rel="canonical" href="' . self::PRODUCT_URL . '">', false)
            ->assertSee('Bóng tiêu chuẩn. Bề mặt PU.')
            ->assertSee('270.000 VNĐ')
            ->assertSee('Còn 4 trong kho')
            ->assertSee('data-product-buy', false)
            ->assertSee('Đăng nhập để có thể đánh giá')
            ->assertDontSee('class="product-review-form"', false);

        $data = $this->structuredData($page->getContent());
        $offer = $data[0]['offers'];
        $this->assertSame('Product', $data[0]['@type']);
        $this->assertSame(['http://localhost/images/ball.webp'], $data[0]['image']);
        $this->assertSame(270000, $offer['price']);
        $this->assertSame('VND', $offer['priceCurrency']);
        $this->assertSame('https://schema.org/InStock', $offer['availability']);
        $this->assertArrayNotHasKey('aggregateRating', $data[0]);
        $this->assertSame('BreadcrumbList', $data[1]['@type']);
        $this->assertSame(self::PRODUCT_URL, $data[1]['itemListElement'][3]['item']);

        DB::table('products')->update(['amount' => 0]);
        $soldOut = $this->get('http://localhost/en/detail/23')->assertOk()
            ->assertSee('<link rel="canonical" href="http://localhost/en/detail/23">', false)
            ->assertSee('Out of stock')
            ->assertDontSee('data-product-buy', false);
        $this->assertSame('https://schema.org/OutOfStock', $this->structuredData($soldOut->getContent())[0]['offers']['availability']);

        DB::table('products')->update(['status' => ProductEnum::STATUS_NO_ACTIVE]);
        $this->get(self::PRODUCT_URL)->assertNotFound();
        $this->get('http://localhost/detail/99')->assertNotFound();
    }

    public function test_reviews_require_a_successful_order_for_the_same_buyer_and_product(): void
    {
        $this->post(self::VOTE_URL, self::REVIEW)->assertRedirect('http://localhost/auth/login');
        $this->signInAs(7);

        foreach ([OrderEnum::WAITING_CONFIRM, OrderEnum::CONFIRM, OrderEnum::CANCEL, OrderEnum::FAILURE] as $status) {
            $this->order($status, [['user_id' => 7, 'id' => 23, 'amount' => 1]]);
        }
        $this->order(OrderEnum::SUCCESS, [
            ['user_id' => 7, 'id' => 9, 'amount' => 1],
            ['user_id' => 8, 'id' => 23, 'amount' => 1],
        ]);
        $this->order(OrderEnum::SUCCESS, [['user_id' => 7, 'id' => 23, 'amount' => 0]]);
        $this->order(OrderEnum::SUCCESS, 'invalid order data');

        $this->get(self::PRODUCT_URL)->assertOk()->assertSee('Đơn hàng của tôi')
            ->assertDontSee('class="product-review-form"', false);
        $this->postJson(self::VOTE_URL, self::REVIEW)->assertForbidden();
        $this->postJson('http://localhost/en/vote', self::REVIEW)->assertForbidden();
        $this->assertDatabaseCount('votes', 0);
    }

    public function test_adding_to_cart_shows_the_storefront_success_notification(): void
    {
        require_once module_path('Products', 'Database/Migrations/2024_06_08_160343_carts.php');
        (new \Carts())->up();
        $this->signInAs(7);

        $this->from(self::PRODUCT_URL)->post('http://localhost/insert-cart', ['product_id' => 23, 'amount' => 1])
            ->assertRedirect(self::PRODUCT_URL);
        $this->get(self::PRODUCT_URL)->assertOk()
            ->assertSee('data-notice-type="success"', false)
            ->assertSee('Đã cập nhật giỏ hàng')
            ->assertSee('Sản phẩm đã được thêm vào giỏ hàng của bạn.')
            ->assertDontSee('class="flasher-js"', false);
    }

    public function test_completed_purchase_allows_one_review_and_only_its_author_can_remove_it(): void
    {
        $this->signInAs(7);
        $orderId = $this->order(OrderEnum::SUCCESS, [['user_id' => '7', 'id' => '23', 'amount' => '2']]);
        $this->get(self::PRODUCT_URL)->assertOk()->assertSee('class="product-review-form"', false);

        DB::table('orders')->where('id', $orderId)->update(['status' => OrderEnum::FAILURE]);
        $this->postJson(self::VOTE_URL, self::REVIEW)->assertForbidden();
        DB::table('orders')->where('id', $orderId)->update(['status' => OrderEnum::SUCCESS]);

        $this->postJson(self::VOTE_URL, array_replace(self::REVIEW, ['star' => 2.5]))
            ->assertUnprocessable()->assertJsonValidationErrors('star');
        $this->postJson(self::VOTE_URL, array_replace(self::REVIEW, ['model' => 'Orders']))
            ->assertUnprocessable()->assertJsonValidationErrors('model');

        $review = self::REVIEW + ['description' => '<b>Bóng tốt</b>'];
        $location = self::PRODUCT_URL . '#reviews';
        $this->post(self::VOTE_URL, $review)->assertRedirect($location);
        $this->post(self::VOTE_URL, $review)->assertRedirect($location);
        $this->assertDatabaseCount('votes', 1);
        $this->assertDatabaseHas('votes', ['user_id' => 7, 'model_id' => 23, 'star' => 5]);

        $page = $this->get(self::PRODUCT_URL)->assertOk()->assertSee('Đánh giá của bạn')
            ->assertSee('<b>Bóng tốt</b>')->assertDontSee('<b>Bóng tốt</b>', false)
            ->assertDontSee('class="product-review-form"', false);
        $this->assertSame(5, $this->structuredData($page->getContent())[0]['aggregateRating']['ratingValue']);

        $this->signInAs(8);
        $this->post(self::VOTE_URL . '/delete', self::REVIEW)->assertRedirect($location);
        $this->assertDatabaseCount('votes', 1);
        $this->signInAs(7);
        $this->post(self::VOTE_URL . '/delete', self::REVIEW)->assertRedirect($location);
        $this->assertDatabaseCount('votes', 0);
        $this->assertDatabaseHas('products', ['id' => 23, 'vote' => 0]);
    }

    private function signInAs(int $userId): void
    {
        $this->actingAs((new User())->forceFill(['id' => $userId, 'name' => 'Khách hàng', 'status' => 1]), 'user');
    }

    private function order(int $status, $lines): int
    {
        return DB::table('orders')->insertGetId([
            'name' => 'Khách hàng',
            'number_phone' => '0123456789',
            'address' => 'Nam Định',
            'payment' => 'Tiền mặt',
            'product_json' => is_array($lines) ? json_encode($lines) : $lines,
            'total' => 270000,
            'status' => $status,
        ]);
    }

    private function structuredData(string $html): array
    {
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);

        return json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
    }
}
