<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Accounts\Models\Admins;
use Modules\Products\Models\Media;
use Tests\TestCase;

class AdminMediaTest extends TestCase
{
    private const INDEX = 'http://localhost/admin/products/medias';
    private const EMBED_URL = 'https://www.youtube.com/embed/YwK7op47OGY';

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
        require_once module_path('Sell', 'Database/Migrations/2024_07_07_181713_create_media.php');
        require_once module_path('Base', 'Database/Migrations/2026_11_23_091000_create_member_notifications.php');
        (new \CreateMedia())->up();
        (new \CreateMemberNotifications())->up();
        Cache::put('sell.site_info.v1', (object) ['logo' => '']);

        $this->actingAs((new Admins())->forceFill(['id' => 1, 'name' => 'Admin', 'status' => 1]), 'admin');
    }

    public function test_editing_a_video_keeps_its_image_and_accepts_a_full_youtube_embed(): void
    {
        $id = DB::table('medias')->insertGetId([
            'title' => 'Video cũ', 'image' => '/images/cover.webp', 'youtube' => self::EMBED_URL,
        ]);
        $edit = self::INDEX . '/edit/' . $id;
        $this->get($edit)->assertOk()->assertSee('<textarea id="field-youtube"', false)->assertSee(self::EMBED_URL);

        $this->from($edit)->post(self::INDEX . '/update', [
            'id' => $id, 'title' => 'Tiêu đề mới', 'image' => '', 'youtube' => self::EMBED_URL,
        ])->assertRedirect($edit)->assertSessionHasNoErrors();

        $embedCode = '<iframe width="560" height="315"' . "\n"
            . 'src="' . self::EMBED_URL . '?si=example&amp;start=90" title="YouTube video player" allowfullscreen></iframe>';
        $this->from($edit)->post(self::INDEX . '/update', [
            'id' => $id, 'title' => 'Tiêu đề mới', 'youtube' => $embedCode,
        ])->assertRedirect($edit)->assertSessionHasNoErrors();

        $url = self::EMBED_URL . '?si=example&start=90';
        $this->assertDatabaseHas('medias', [
            'id' => $id, 'title' => 'Tiêu đề mới', 'image' => '/images/cover.webp', 'youtube' => $url,
        ]);
        $this->get(self::INDEX)->assertOk()->assertSee('src="' . e($url) . '"', false);
        $this->get('http://localhost/media/' . $id)->assertOk()
            ->assertSee('src="' . e(str_replace('www.youtube.com', 'www.youtube-nocookie.com', $url)) . '"', false);
    }

    public function test_creation_requires_an_image_and_accepts_youtube_embeds(): void
    {
        $disk = Storage::fake(env('FILESYSTEM_DRIVER', 'local'));
        $create = self::INDEX . '/create';
        $url = str_replace('www.youtube.com', 'www.youtube-nocookie.com', self::EMBED_URL);
        $details = [
            'title' => 'Video mới', 'youtube' => "<iframe src='{$url}' allowfullscreen></iframe>", 'rdo_option' => 1,
        ];
        $this->from($create)->post(self::INDEX . '/store', $details + ['id' => 1])
            ->assertRedirect($create)->assertSessionHasErrors('image');

        $this->post(self::INDEX . '/store', $details + ['image' => UploadedFile::fake()->image('cover.jpg')])
            ->assertRedirect(self::INDEX)->assertSessionHasNoErrors();
        $media = Media::query()->sole();
        $this->assertSame($url, $media->youtube);
        $disk->assertExists('public/' . $media->image);

        $originalImage = $media->image;
        $this->post(self::INDEX . '/update', [
            'id' => $media->id, 'title' => $media->title, 'youtube' => 'https://youtu.be/YwK7op47OGY',
            'image' => UploadedFile::fake()->image('replacement.png'), 'rdo_option' => 1,
        ])->assertRedirect(self::INDEX)->assertSessionHasNoErrors();
        $this->assertSame(self::EMBED_URL, $media->refresh()->youtube);
        $this->assertNotSame($originalImage, $media->image);
        $disk->assertExists('public/' . $media->image);
    }

    public function test_embed_from_another_host_is_rejected_and_redisplayed_as_text(): void
    {
        $create = self::INDEX . '/create';
        $embedCode = '<iframe src="https://example.test/embed/YwK7op47OGY"></iframe>';
        $this->from($create)->post(self::INDEX . '/store', ['title' => 'Video', 'youtube' => $embedCode])
            ->assertRedirect($create)->assertSessionHasErrors(['youtube', 'image']);
        $this->assertDatabaseCount('medias', 0);
        $this->get($create)->assertOk()->assertSee($embedCode)->assertDontSee($embedCode, false);
    }
}
