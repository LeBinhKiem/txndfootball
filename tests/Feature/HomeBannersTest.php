<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Modules\Accounts\Models\Admins;
use Modules\Products\Models\Banner;
use Tests\TestCase;

class HomeBannersTest extends TestCase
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
        require_once module_path('Products', 'Database/Migrations/2026_11_21_120000_create_banners_table.php');
        (new \CreateBannersTable())->up();

        Schema::create('info', function (Blueprint $table) {
            $table->id();
        });
        Cache::put('sell.homepage.data.v3', [
            'items' => collect(), 'blogs' => collect(), 'medias' => collect(), 'nextMatch' => null, 'ranks' => [],
        ]);
        Storage::fake('public');
    }

    public function test_admin_can_create_replace_and_delete_banner_images(): void
    {
        $index = 'http://localhost/admin/products/banners';
        $this->get($index)->assertRedirect('http://localhost/admin/auth/login');
        $this->post($index)->assertRedirect('http://localhost/admin/auth/login');

        $this->actingAs((new Admins())->forceFill(['id' => 1, 'name' => 'Admin', 'status' => 1]), 'admin');

        $this->get($index . '/create')->assertOk()->assertSee('name="image"', false);
        $details = ['alt_text' => 'Đội bóng ở Thiên Trường', 'sort_order' => 10, 'is_visible' => 1];
        $this->from($index . '/create')->post($index, $details)->assertSessionHasErrors('image');
        $invalidFile = UploadedFile::fake()->createWithContent('team.jpg', 'Not an image');
        $this->post($index, $details + [
            'image' => new UploadedFile($invalidFile->getPathname(), 'team.jpg', 'image/jpeg', UPLOAD_ERR_OK, true),
        ])
            ->assertSessionHasErrors('image');
        $this->assertDatabaseCount('banners', 0);
        $this->post($index, $details + ['image' => UploadedFile::fake()->image('team.jpg', 960, 480)])
            ->assertRedirect($index);

        $banner = Banner::query()->sole();
        $originalPath = $banner->image_path;
        Storage::disk('public')->assertExists($originalPath);
        $this->get($index)->assertOk()->assertSee($details['alt_text'])->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get("{$index}/{$banner->id}/edit")->assertOk()->assertSee($details['alt_text']);

        $details['is_visible'] = 0;
        $this->post("{$index}/{$banner->id}", $details + ['_method' => 'PUT'])->assertRedirect($index);
        $this->assertFalse($banner->refresh()->is_visible);
        $this->assertSame($originalPath, $banner->image_path);

        $this->post("{$index}/{$banner->id}", $details + [
            '_method' => 'PUT', 'image' => UploadedFile::fake()->image('stadium.png', 960, 480),
        ])->assertRedirect($index);
        $replacementPath = $banner->refresh()->image_path;
        Storage::disk('public')->assertExists($replacementPath);
        Storage::disk('public')->assertMissing($originalPath);

        $this->post("{$index}/{$banner->id}", ['_method' => 'DELETE'])->assertRedirect($index);
        $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
        Storage::disk('public')->assertMissing($replacementPath);
    }

    public function test_homepage_shows_only_visible_banners_in_order_and_uses_localized_alt_text(): void
    {
        $this->get('http://localhost/')->assertOk()->assertSee('images/background_home.webp')
            ->assertDontSee('data-banner-controls');

        Banner::create(['image_path' => 'banners/second.jpg', 'alt_text' => 'Ảnh đội bóng', 'sort_order' => 2]);
        $this->get('http://localhost/')->assertSee('banners/second.jpg')->assertDontSee('data-banner-controls');

        Banner::create([
            'image_path' => 'banners/first.jpg', 'alt_text' => 'Ảnh sân Thiên Trường',
            'alt_text_en' => 'Thien Truong Stadium', 'sort_order' => 1,
        ]);
        Banner::create(['image_path' => 'banners/hidden.jpg', 'alt_text' => 'Ảnh ẩn', 'is_visible' => false]);

        $this->get('http://localhost/')->assertOk()
            ->assertSeeInOrder(['banners/first.jpg', 'banners/second.jpg'])
            ->assertSee('alt="Ảnh sân Thiên Trường"', false)
            ->assertSee('aria-label="Ảnh trước"', false)
            ->assertSee('aria-label="Ảnh tiếp theo"', false)
            ->assertDontSee('data-banner-toggle')
            ->assertDontSee('banners/hidden.jpg');
        $this->get('http://localhost/en')->assertOk()
            ->assertSee('alt="Thien Truong Stadium"', false)
            ->assertSee('alt="Ảnh đội bóng"', false)
            ->assertSee('aria-label="Next image"', false);
    }
}
