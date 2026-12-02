<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Accounts\Models\Admins;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    public function test_storefront_flash_is_localized_and_shown_only_once(): void
    {
        config(['cache.default' => 'array', 'session.driver' => 'array']);
        Cache::put('sell.site_info.v1', (object) ['logo' => '']);

        $this->get('http://localhost/en/cart')->assertRedirect('http://localhost/en/auth/login');
        $this->get('http://localhost/en/auth/login')->assertOk()
            ->assertSee('data-notifications data-nosnippet', false)
            ->assertSee('data-notice-type="warning"', false)
            ->assertSee('Sign in to access this page')
            ->assertSee('Dismiss notification')
            ->assertDontSee('class="flasher-js"', false)
            ->assertDontSee('toastr.min.js', false);

        $this->get('http://localhost/en/auth/login')->assertOk()
            ->assertDontSee('data-notice-type="warning"', false);
    }

    public function test_admin_login_displays_the_shared_flash_without_indexing_the_page(): void
    {
        config(['session.driver' => 'array']);

        $this->get('http://localhost/admin')->assertRedirect('http://localhost/admin/auth/login');
        $this->get('http://localhost/admin/auth/login')->assertOk()
            ->assertSee('data-notice-type="warning"', false)
            ->assertSee('Yêu cầu đăng nhập')
            ->assertSee('Đóng thông báo')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('class="flasher-js"', false);
    }

    public function test_admin_banner_removal_shows_success_in_the_admin_layout(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
        ]);
        DB::purge('sqlite');
        require_once module_path('Products', 'Database/Migrations/2026_11_21_120000_create_banners_table.php');
        (new \CreateBannersTable())->up();
        DB::table('banners')->insert(['id' => 1, 'image_path' => 'placeholder.webp', 'alt_text' => 'Banner thử nghiệm']);
        $this->actingAs((new Admins())->forceFill(['id' => 1, 'name' => 'Admin thử nghiệm', 'status' => 1]), 'admin');

        $index = 'http://localhost/admin/products/banners';
        $this->get($index)->assertOk()->assertSee('data-confirm-action="Xóa banner"', false);
        $this->delete($index . '/1')->assertRedirect($index);
        $this->get($index)->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('data-notice-type="success"', false)
            ->assertSee('Đã xóa banner.')
            ->assertDontSee('class="flasher-js"', false);
    }
}
