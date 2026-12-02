<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\Accounts\Models\Admins;
use Modules\Base\Models\Comment;
use Modules\Base\Models\MemberNotification;
use Modules\Products\Models\BLogs;
use Modules\Products\Models\Media;
use Modules\Products\Models\Products;
use Modules\Products\Services\BlogService;
use Modules\Products\Services\MediaService;
use Modules\Products\Services\ProductService;
use Tests\TestCase;

class BlogArticleTest extends TestCase
{
    private const ARTICLE = 'http://localhost/blog/detail/tin-doi-bong.html';
    private const EN_ARTICLE = 'http://localhost/en/blog/detail/tin-doi-bong.html';
    private const ADMIN_BLOG = 'http://localhost/admin/products/blog';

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
        require_once database_path('migrations/2023_08_01_020005_create_admins.php');
        require_once module_path('Products', 'Database/Migrations/2023_09_27_090747_create_blog_category.php');
        require_once module_path('Products', 'Database/Migrations/2023_09_28_034736_create_blog.php');
        require_once module_path('Base', 'Database/Migrations/2024_08_01_214516_create_comments_table.php');
        require_once module_path('Base', 'Database/Migrations/2026_11_23_090000_add_threads_to_comments.php');
        require_once module_path('Base', 'Database/Migrations/2026_12_02_090000_add_interactions_to_comments.php');
        require_once module_path('Base', 'Database/Migrations/2026_12_02_100000_add_admin_authors_to_comments.php');
        require_once module_path('Base', 'Database/Migrations/2026_11_23_091000_create_member_notifications.php');
        require_once module_path('Base', 'Database/Migrations/2026_11_23_092000_create_member_notification_dismissals.php');
        require_once module_path('Products', 'Database/Migrations/2024_06_08_100200_products.php');
        require_once module_path('Sell', 'Database/Migrations/2024_07_07_181713_create_media.php');
        foreach ([
            new \CreateUsersTable(), new \CreateAdmins(), new \CreateBlogCategory(), new \CreateBlog(),
            new \CreateCommentsTable(), new \AddThreadsToComments(), new \AddInteractionsToComments(),
            new \AddAdminAuthorsToComments(), new \CreateMemberNotifications(),
            new \CreateMemberNotificationDismissals(), new \Products(), new \CreateMedia(),
        ] as $migration) {
            $migration->up();
        }

        Cache::put('sell.site_info.v1', (object) ['logo' => '']);
        DB::table('admins')->insert(['id' => 1, 'name' => 'Nhật Nam', 'email' => 'editor@example.test', 'password' => 'unused']);
        DB::table('blog_categories')->insert(['id' => 1, 'name' => 'Đội bóng', 'slug' => 'doi-bong']);
        $this->addArticle(1, 'Tin đội bóng', 'tin-doi-bong', 1);
        $this->addArticle(2, 'Tin liên quan', 'tin-lien-quan', 1);
        $this->addArticle(3, 'Bài chưa xuất bản', 'bai-chua-xuat-ban', 0);
    }

    public function test_only_published_articles_are_public_and_have_matching_structured_data(): void
    {
        $page = $this->get(self::ARTICLE . '?source=news')->assertOk()
            ->assertSee('<link rel="canonical" href="' . self::ARTICLE . '">', false)
            ->assertSee('content="Thông tin &amp; cập nhật đội bóng."', false)
            ->assertSee('<meta name="twitter:description" content="Thông tin &amp; cập nhật đội bóng.">', false)
            ->assertSee('<meta property="article:section" content="Đội bóng">', false)
            ->assertSee('<h2>Nội dung</h2>', false)
            ->assertSee('<img loading="lazy" src="/images/inside.webp"', false)
            ->assertDontSee('loading="lazy" src="/images/cover.webp"', false)
            ->assertSee('Tin liên quan')
            ->assertDontSee('Bài chưa xuất bản');
        $html = $page->getContent();
        $this->assertSame(1, preg_match_all('~<h1\b~i', $html));
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);
        $schema = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
        $this->assertSame('NewsArticle', $schema[0]['@type']);
        $this->assertSame('Tin đội bóng', $schema[0]['headline']);
        $this->assertSame('Nhật Nam', $schema[0]['author']['name']);
        $this->assertSame(['http://localhost/images/cover.webp'], $schema[0]['image']);
        $this->assertSame('2026-10-09T10:00:00+07:00', $schema[0]['datePublished']);
        $this->assertSame('2026-10-09T13:00:00+07:00', $schema[0]['dateModified']);
        $page->assertSee('09/10/2026, 13:00');
        $this->assertSame(self::ARTICLE, $schema[1]['itemListElement'][3]['item']);

        $this->get('http://localhost/blog/detail/bai-chua-xuat-ban.html')->assertNotFound();
        $this->get('http://localhost/blog/detail/khong-ton-tai.html')->assertNotFound();
        $this->get('http://localhost/blog/detail/')->assertStatus(301)->assertRedirect('http://localhost/blog');
    }

    public function test_article_preview_matches_public_seo_and_keeps_formatted_content_in_the_page(): void
    {
        DB::table('blogs')->where('id', 1)->update([
            'logo' => '',
            'tag' => 'Đội bóng|Tin mới',
            'content' => '<h1>Chi tiết</h1><figure><img src="/images/inside.webp" alt="Đội bóng"><figcaption>Chú thích ảnh</figcaption></figure>'
                . '<p onclick="return false">Thông tin chính thức.</p>',
        ]);
        $image = 'http://localhost/images/inside.webp';
        $public = $this->get(self::ARTICLE)->assertOk()
            ->assertSee('<meta property="og:image" content="' . $image . '">', false)
            ->assertSee('<meta name="twitter:image" content="' . $image . '">', false)
            ->assertSee('<meta property="article:tag" content="Tin mới">', false)
            ->assertDontSee('class="news-article__cover"', false);
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $public->getContent(), $match);
        $this->assertSame([$image], json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@graph'][0]['image']);

        $preview = $this->actingAs(Admins::findOrFail(1), 'admin')->get(self::ADMIN_BLOG . '/view/1')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<h1 id="admin-article-title">Tin đội bóng</h1>', false)
            ->assertSee('Tin đội bóng | Thép Xanh Nam Định FC')
            ->assertSee('Thông tin &amp; cập nhật đội bóng.', false)->assertSee(self::ARTICLE)
            ->assertSee($image)->assertSee('<h2>Chi tiết</h2>', false)
            ->assertSee('<figcaption>Chú thích ảnh</figcaption>', false)
            ->assertSee('<p>Thông tin chính thức.</p>', false)
            ->assertDontSee('<iframe', false)->assertDontSee('onclick="return false"', false);
        $this->assertSame(1, preg_match_all('~<h1\b~i', $preview->getContent()));
    }

    public function test_readers_return_to_the_localized_comment_section_after_login(): void
    {
        DB::table('users')->insert([
            'id' => 7, 'name' => 'supporter', 'full_name' => 'Cổ động viên',
            'email' => 'supporter@example.test', 'password' => Hash::make('test-password'),
        ]);
        $login = 'http://localhost/en/auth/login?article=tin-doi-bong';
        $this->get(self::EN_ARTICLE)->assertOk()->assertSee('href="' . $login . '"', false)
            ->assertDontSee('class="article-comment-form"', false);
        $this->post('http://localhost/en/comment/1', ['comment' => 'Guest'])->assertRedirect('http://localhost/en/auth/login');
        $this->get($login)->assertOk()->assertSee('action="' . $login . '"', false);
        $this->post($login, ['name' => 'supporter', 'password' => 'test-password'])
            ->assertRedirect(self::EN_ARTICLE . '#comments');
        $this->get(self::EN_ARTICLE)->assertOk()->assertSee('Post comment');
    }

    public function test_comment_content_is_validated_and_only_its_author_can_delete_it(): void
    {
        $user = (new User())->forceFill(['id' => 7, 'name' => 'reader', 'status' => 1]);
        $this->actingAs($user, 'user');
        $url = 'http://localhost/comment/1';
        $this->post($url, ['comment' => '  '])->assertRedirect(self::ARTICLE . '#comments')
            ->assertSessionHasErrors('comment');
        $this->postJson($url, ['comment' => str_repeat('a', 1001)])->assertStatus(422)->assertJsonValidationErrors('comment');
        $this->postJson($url, ['comment' => ['not text']])->assertStatus(422)->assertJsonValidationErrors('comment');
        $this->post('http://localhost/comment/3', ['comment' => 'Draft'])->assertNotFound();
        $text = "Cảm ơn đội bóng!\n<b>Bình luận văn bản</b>";
        $this->post($url, ['comment' => '  ' . $text . '  ', 'user_id' => 8, 'blog_id' => 2])
            ->assertRedirect(self::ARTICLE . '#comments');
        $this->assertDatabaseHas('comments', ['blog_id' => 1, 'user_id' => 7, 'comment' => $text]);
        $commentId = DB::table('comments')->value('id');
        $this->get(self::ARTICLE)->assertOk()->assertSee('data-confirm-action="Xóa bình luận"', false)
            ->assertSee('&lt;b&gt;Bình luận văn bản&lt;/b&gt;', false)
            ->assertDontSee('<b>Bình luận văn bản</b>', false);

        $this->actingAs((new User())->forceFill(['id' => 8, 'name' => 'other', 'status' => 1]), 'user');
        $deleteUrl = 'http://localhost/comment/' . $commentId;
        $this->get(self::ARTICLE)->assertOk()->assertDontSee('data-confirm-action="Xóa bình luận"', false);
        $this->delete($deleteUrl)->assertForbidden();
        $this->assertDatabaseHas('comments', ['id' => $commentId]);
        $this->actingAs($user, 'user')->delete($deleteUrl)->assertRedirect(self::ARTICLE . '#comments');
        $this->assertDatabaseMissing('comments', ['id' => $commentId]);
    }

    public function test_comments_paginate_with_stable_anchors_and_are_throttled_per_reader(): void
    {
        $this->actingAs((new User())->forceFill(['id' => 7, 'name' => 'reader', 'status' => 1]), 'user');
        DB::table('comments')->insert(['blog_id' => 1, 'user_id' => 99, 'comment' => 'Bình luận cũ']);
        for ($number = 1; $number <= 5; $number++) {
            $this->post('http://localhost/comment/1', ['comment' => 'Bình luận ' . $number])->assertRedirect();
        }
        $this->post('http://localhost/comment/1', ['comment' => 'Bình luận ngoài giới hạn'])->assertStatus(429);
        $this->get(self::ARTICLE)->assertOk()->assertSee('?page=2#comments', false)
            ->assertSeeInOrder(['Bình luận 5', 'Bình luận 4'])->assertDontSee('Bình luận cũ');
        $this->get(self::ARTICLE . '?page=2')->assertOk()->assertSee('Bình luận cũ')
            ->assertSee('Thành viên')->assertSee('<link rel="canonical" href="' . self::ARTICLE . '">', false);
        $this->get(self::ARTICLE . '?page=3')->assertRedirect(self::ARTICLE . '#comments');
    }

    public function test_replies_follow_a_thread_across_pages_and_only_the_parent_author_is_notified(): void
    {
        $author = $this->member('author');
        $reader = $this->member('reader');
        $outsider = $this->member('outsider');
        $thread = Comment::create(['blog_id' => 1, 'user_id' => $author->id, 'comment' => 'Chủ đề cũ']);
        for ($number = 1; $number <= 6; $number++) {
            Comment::create(['blog_id' => 1, 'user_id' => $author->id, 'comment' => 'Chủ đề mới ' . $number]);
        }

        $this->actingAs($reader, 'user');
        $this->post('http://localhost/comment/2', ['comment' => 'Wrong article', 'parent_id' => $thread->id])
            ->assertNotFound();
        $this->post('http://localhost/comment/1', ['comment' => ' ', 'parent_id' => $thread->id])
            ->assertRedirect(self::ARTICLE . '?comment=' . $thread->id . '#comment-' . $thread->id)
            ->assertSessionHasErrors('comment', null, 'commentReply');
        $this->post('http://localhost/en/comment/1', ['comment' => 'Nội dung trả lời', 'parent_id' => $thread->id])
            ->assertRedirect(self::EN_ARTICLE . '?comment=8#comment-8');
        $this->assertDatabaseHas('comments', ['id' => 8, 'parent_id' => $thread->id, 'thread_id' => $thread->id]);
        $page = $this->get(self::EN_ARTICLE . '?comment=8')->assertOk()
            ->assertSeeInOrder(['Chủ đề cũ', 'Reply to author', 'Nội dung trả lời'])
            ->assertDontSee('Chủ đề mới 6');
        $this->assertMatchesRegularExpression(
            '~<p class="article-comment__text">\s*<a class="article-comment__reference"[^>]*>author</a>\s*<span class="article-comment__message">Nội dung trả lời</span>\s*</p>~u',
            $page->getContent()
        );

        $this->post('http://localhost/comment/1', ['comment' => 'Mình bổ sung', 'parent_id' => 8])->assertRedirect();
        $this->assertDatabaseHas('comments', ['id' => 9, 'parent_id' => 8, 'thread_id' => $thread->id]);
        $this->assertSame(1, MemberNotification::count());
        $notice = MemberNotification::firstOrFail();
        $this->assertSame($author->id, (int) $notice->recipient_id);

        $this->actingAs($outsider, 'user')->get('http://localhost/notifications/unread')->assertJson(['count' => 0]);
        $this->post('http://localhost/notifications/' . $notice->id . '/open')->assertNotFound();
        $this->actingAs($author, 'user')->get('http://localhost/en/notifications')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('reader replied to your comment');
        $this->get('http://localhost/notifications/unread')->assertJson(['count' => 1]);
        $this->post('http://localhost/en/notifications/' . $notice->id . '/open')
            ->assertRedirect(self::EN_ARTICLE . '?comment=8#comment-8');
        $this->get('http://localhost/notifications/unread')->assertJson(['count' => 0]);
    }

    public function test_only_authors_can_edit_before_the_fifteen_minute_deadline_and_deletion_preserves_replies(): void
    {
        $author = $this->member('author');
        $reader = $this->member('reader');
        $this->travelTo(now()->startOfSecond());
        $thread = Comment::create(['blog_id' => 1, 'user_id' => $author->id, 'comment' => 'Bản đầu']);
        $reply = Comment::create([
            'blog_id' => 1, 'user_id' => $reader->id, 'comment' => 'Nội dung còn lại',
            'parent_id' => $thread->id, 'thread_id' => $thread->id,
        ]);
        $url = 'http://localhost/comment/' . $thread->id;
        $this->actingAs($reader, 'user')->patch($url, ['comment' => 'Không phải tác giả'])->assertForbidden();

        $this->actingAs($author, 'user');
        $this->travelTo($thread->created_at->copy()->addSeconds(899));
        $this->get(self::ARTICLE)->assertOk()->assertSee('id="edit-' . $thread->id . '"', false);
        $this->patch($url, ['comment' => 'Bản đã sửa'])->assertRedirect();
        $this->assertDatabaseHas('comments', ['id' => $thread->id, 'comment' => 'Bản đã sửa']);

        $this->travelTo($thread->created_at->copy()->addMinutes(15));
        $this->get(self::ARTICLE)->assertOk()->assertDontSee('id="edit-' . $thread->id . '"', false);
        $this->patch($url, ['comment' => 'Quá thời gian'])->assertForbidden();
        $this->delete($url)->assertRedirect(self::ARTICLE . '#comments');
        $this->get(self::ARTICLE)->assertOk()->assertSee('Bình luận đã bị xóa.')
            ->assertSee('Nội dung còn lại')->assertDontSee('Bản đã sửa');
        $this->actingAs($reader, 'user')->delete('http://localhost/comment/' . $reply->id)
            ->assertRedirect(self::ARTICLE . '#comments');
        $this->assertDatabaseMissing('comments', ['id' => $thread->id]);
    }

    public function test_comment_reactions_are_independent_and_refresh_without_the_rest_of_the_article(): void
    {
        $first = $this->member('first');
        $second = $this->member('second');
        $comment = Comment::create(['blog_id' => 1, 'user_id' => $first->id, 'comment' => 'Cố lên Nam Định!']);
        $url = 'http://localhost/comment/' . $comment->id . '/reaction';

        $this->put($url, ['reaction' => 'like'])->assertRedirect('http://localhost/auth/login');
        $this->actingAs($first, 'user')->putJson($url, ['reaction' => 'like'])->assertOk()->assertJsonStructure(['html']);
        $this->putJson($url, ['reaction' => 'love'])->assertOk();
        $this->putJson($url, ['reaction' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors('reaction');
        $this->actingAs($second, 'user')->putJson($url, ['reaction' => 'haha'])->assertOk();
        $this->assertDatabaseCount('comment_reactions', 2);

        $this->get(self::EN_ARTICLE, ['X-Article-Comments' => '1'])->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')->assertSee('Love 1')
            ->assertSee('Haha 1')->assertSee('Cố lên Nam Định!')->assertDontSee('<!doctype html>', false);
        $this->putJson($url, ['reaction' => null])->assertOk();
        $this->assertDatabaseHas('comment_reactions', ['comment_id' => $comment->id, 'user_id' => $first->id, 'reaction' => 'love']);
        $this->assertDatabaseMissing('comment_reactions', ['comment_id' => $comment->id, 'user_id' => $second->id]);
    }

    public function test_comment_attachments_and_stickers_support_media_only_posts_and_are_removed_with_the_comment(): void
    {
        $disk = Storage::fake('local');
        $author = $this->member('author');
        $this->actingAs($author, 'user');
        $postUrl = 'http://localhost/comment/1';

        $this->postJson($postUrl, ['attachment' => UploadedFile::fake()->create('image.svg', 1, 'image/svg+xml')])
            ->assertUnprocessable()->assertJsonValidationErrors('attachment');
        $this->postJson($postUrl, ['sticker' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors('sticker');
        $this->postJson($postUrl, ['attachment' => UploadedFile::fake()->image('support.png'), 'sticker' => 'goal'])
            ->assertUnprocessable()->assertJsonValidationErrors('sticker');
        $this->post($postUrl, ['attachment' => UploadedFile::fake()->image('support.png')], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['url' => self::ARTICLE . '?comment=1#comment-1']);
        $comment = Comment::firstOrFail();
        $disk->assertExists($comment->attachment);
        $imageUrl = 'http://localhost/comment/' . $comment->id . '/attachment';
        $this->get($imageUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(self::ARTICLE)->assertOk()->assertSee($imageUrl);
        $this->postJson($postUrl, ['sticker' => 'goal', 'parent_id' => $comment->id])->assertOk();
        $this->get(self::ARTICLE)->assertOk()->assertSee('⚽')->assertSee('Bóng đá');
        $this->patchJson('http://localhost/comment/' . $comment->id, ['comment' => 'Ảnh cổ vũ'])->assertOk();
        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'attachment' => $comment->attachment, 'comment' => 'Ảnh cổ vũ']);
        $this->deleteJson('http://localhost/comment/' . $comment->id)->assertOk();
        $disk->assertMissing($comment->attachment);
        $this->get($imageUrl)->assertNotFound();
        $this->assertDatabaseHas('comments', ['parent_id' => $comment->id, 'sticker' => 'goal']);
    }

    public function test_article_preview_and_comment_moderation_require_an_active_admin(): void
    {
        $member = $this->member('reader');
        $comment = Comment::create(['blog_id' => 1, 'user_id' => $member->id, 'comment' => 'Bình luận của thành viên']);
        $preview = self::ADMIN_BLOG . '/view/1';
        $post = self::ADMIN_BLOG . '/1/comments';
        $moderate = self::ADMIN_BLOG . '/comments/' . $comment->id;
        $login = 'http://localhost/admin/auth/login';

        $this->actingAs($member, 'user')->get($preview)->assertRedirect($login);
        $this->post($post, ['comment' => 'Thử bình luận'])->assertRedirect($login);
        $this->delete($moderate)->assertRedirect($login);
        $this->assertDatabaseHas('comments', ['id' => $comment->id]);

        $admin = Admins::findOrFail(1);
        $admin->status = 0;
        $this->actingAs($admin, 'admin')->get($preview)->assertForbidden();
        $this->deleteJson($moderate)->assertForbidden();
        $this->postJson($post, ['comment' => 'Đã dừng hoạt động'])->assertForbidden();
        $admin->status = 1;

        $this->get(self::ADMIN_BLOG)->assertOk()->assertSee('href="' . $preview . '"', false);
        $this->get(self::ADMIN_BLOG . '/view/3')->assertNotFound();
        $this->postJson(self::ADMIN_BLOG . '/3/comments', ['comment' => 'Bài chưa xuất bản'])->assertNotFound();
        $this->get($preview)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Tin đội bóng')->assertSee('Thông tin SEO')->assertSee('Thông tin chính thức.')
            ->assertSee('Bình luận của thành viên')->assertSee('action="' . $moderate . '"', false)
            ->assertSee('action="' . $post . '"', false)->assertDontSee('id="edit-' . $comment->id . '"', false);
    }

    public function test_admin_can_post_reply_edit_and_moderate_using_the_shared_article_discussion(): void
    {
        $member = $this->member('reader');
        $admin = Admins::findOrFail($member->id);
        $thread = Comment::create(['blog_id' => 1, 'user_id' => $member->id, 'comment' => 'Câu hỏi của thành viên']);
        $post = self::ADMIN_BLOG . '/1/comments';
        $preview = self::ADMIN_BLOG . '/view/1';
        $this->actingAs($member, 'user')->actingAs($admin, 'admin');

        $this->post($post, ['comment' => ' '])->assertRedirect($preview . '#comments')->assertSessionHasErrors('comment');
        $this->postJson($post, ['comment' => 'Thông tin từ câu lạc bộ', 'user_id' => $member->id, 'admin_id' => 99])
            ->assertOk()->assertJson(['url' => $preview . '?comment=2#comment-2']);
        $this->assertDatabaseHas('comments', ['id' => 2, 'admin_id' => $admin->id, 'user_id' => 0]);
        $this->postJson($post, ['comment' => 'Phản hồi từ quản trị viên', 'parent_id' => $thread->id])
            ->assertOk()->assertJson(['url' => $preview . '?comment=3#comment-3']);
        $this->assertDatabaseHas('member_notifications', ['subject_id' => 3, 'recipient_id' => $member->id]);
        $this->get('http://localhost/notifications/recent')->assertOk()->assertSee('Nhật Nam đã trả lời bình luận của bạn');

        $this->get($preview . '?comment=3', ['X-Article-Comments' => '1'])->assertOk()->assertSee('data-count="3"', false)
            ->assertSee('Quản trị viên')->assertSee('Phản hồi từ quản trị viên')->assertDontSee('<!doctype html>', false);
        $this->get(self::ARTICLE)->assertOk()->assertSee('Thông tin từ câu lạc bộ')->assertSee('Nhật Nam')->assertSee('Quản trị viên');
        $this->postJson('http://localhost/comment/1', ['comment' => 'Cảm ơn!', 'parent_id' => 2])->assertOk();
        $this->assertDatabaseCount('member_notifications', 1);

        $this->deleteJson('http://localhost/comment/2')->assertForbidden();
        $this->patchJson(self::ADMIN_BLOG . '/comments/' . $thread->id, ['comment' => 'Không được sửa'])->assertForbidden();
        $this->patchJson(self::ADMIN_BLOG . '/comments/2', ['comment' => 'Đã cập nhật'])
            ->assertOk()->assertJson(['url' => $preview . '?comment=2#comment-2']);
        $this->deleteJson(self::ADMIN_BLOG . '/comments/' . $thread->id)->assertOk();
        $this->deleteJson(self::ADMIN_BLOG . '/comments/2')->assertOk();
        $this->get(self::ARTICLE)->assertOk()->assertSee('Bình luận đã bị xóa.')
            ->assertSee('Phản hồi từ quản trị viên')->assertSee('Cảm ơn!')
            ->assertDontSee('Câu hỏi của thành viên')->assertDontSee('Đã cập nhật');
    }

    public function test_publications_appear_once_and_read_state_is_separate_for_each_member(): void
    {
        $blogs = app(BlogService::class);
        $products = app(ProductService::class);
        $media = app(MediaService::class);
        $blogs->insert(['title' => 'Bài vừa xuất bản', 'slug' => 'bai-vua-xuat-ban', 'admin_id' => 1, 'blog_category_id' => 1, 'status' => 0]);
        $products->insert(['name' => 'Áo đấu mới', 'category_id' => 1, 'price' => 1000, 'image' => '/images/cover.webp', 'status' => 0]);
        $media->insert(['title' => 'Video mới nhất', 'image' => '/images/cover.webp', 'youtube' => 'https://youtu.be/abcdefghijk']);

        $blogId = BLogs::where('slug', 'bai-vua-xuat-ban')->value('id');
        $productId = Products::value('id');
        $this->assertSame(1, MemberNotification::count());
        $blogs->updateByID($blogId, ['status' => 1]);
        $blogs->updateByID($blogId, ['status' => 0]);
        $blogs->updateByID($blogId, ['status' => 1, 'slug' => 'bai-da-doi-duong-dan']);
        $products->updateByID($productId, ['status' => 1]);
        $media->updateByID(Media::value('id'), ['title' => 'Video mới cập nhật']);
        $this->assertSame(3, MemberNotification::count());

        $first = $this->member('first');
        $second = $this->member('second');
        $this->actingAs($first, 'user')->get('http://localhost/notifications')->assertOk()
            ->assertSee('Bài vừa xuất bản')->assertSee('Áo đấu mới')->assertSee('Video mới cập nhật');
        $this->get('http://localhost/notifications/unread')->assertJson(['count' => 3]);
        $publication = MemberNotification::where('subject_type', BLogs::class)->firstOrFail();
        $this->post('http://localhost/notifications/' . $publication->id . '/open')
            ->assertRedirect('http://localhost/blog/detail/bai-da-doi-duong-dan.html');
        $this->post('http://localhost/notifications/read-all')->assertRedirect('http://localhost/notifications');
        $this->get('http://localhost/notifications/unread')->assertJson(['count' => 0]);
        $this->actingAs($second, 'user')->get('http://localhost/notifications/unread')->assertJson(['count' => 3]);
        $products->updateByID($productId, ['status' => 0]);
        $this->get('http://localhost/notifications/unread')->assertJson(['count' => 2]);
        $this->get('http://localhost/notifications')->assertOk()->assertDontSee('Áo đấu mới');
    }

    public function test_recent_notifications_and_bulk_actions_share_member_visibility_and_filters(): void
    {
        $first = $this->member('first');
        $second = $this->member('second');
        MemberNotification::record(BLogs::findOrFail(1));
        MemberNotification::record(BLogs::findOrFail(2));
        $reply = Comment::create(['blog_id' => 1, 'user_id' => $first->id, 'comment' => 'Phản hồi riêng']);
        MemberNotification::record($reply, $second->id);
        $public = MemberNotification::whereNull('recipient_id')->orderBy('id')->pluck('id')->all();
        $private = MemberNotification::where('recipient_id', $second->id)->value('id');
        $inbox = 'http://localhost/notifications';
        $manage = $inbox . '/manage';

        $this->get($inbox . '/recent')->assertRedirect('http://localhost/auth/login');
        $this->actingAs($first, 'user')->get($inbox . '/recent')->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertSeeInOrder(['Tin liên quan', 'Tin đội bóng'])
            ->assertDontSee('đã trả lời bình luận của bạn');
        $this->get($inbox)->assertOk()->assertSee('data-inbox-select-all', false)->assertSee('data-recent-url=', false);
        $this->postJson($manage, ['action' => 'read', 'ids' => []])->assertStatus(422)->assertJsonValidationErrors('ids');

        $this->post($manage, ['action' => 'read', 'ids' => [$public[0]], 'filter' => 'unread'])
            ->assertRedirect($inbox . '?filter=unread');
        $this->get($inbox . '?filter=read')->assertOk()->assertSee('Tin đội bóng')->assertDontSee('Tin liên quan');
        $this->get($inbox . '?filter=unread')->assertOk()->assertSee('Tin liên quan')->assertDontSee('Tin đội bóng');
        $this->get($inbox . '/unread')->assertJson(['count' => 1]);
        $this->post($manage, ['action' => 'unread', 'ids' => [$public[0]]])->assertRedirect($inbox);
        $this->get($inbox . '/unread')->assertJson(['count' => 2]);

        $this->post($manage, ['action' => 'delete', 'ids' => array_merge($public, [$private])])->assertRedirect($inbox);
        $this->get($inbox . '/recent')->assertOk()->assertSee('Bạn chưa có thông báo nào.');
        $this->get($inbox . '/unread')->assertJson(['count' => 0]);
        $this->post($inbox . '/' . $public[0] . '/open')->assertNotFound();
        $this->assertDatabaseMissing('member_notification_dismissals', [
            'user_id' => $first->id, 'notification_id' => $private,
        ]);
        $this->assertSame(3, MemberNotification::count());
        $this->actingAs($second, 'user')->get($inbox . '/unread')->assertJson(['count' => 3]);
        $this->get($inbox . '/recent')->assertOk()->assertSee('first đã trả lời bình luận của bạn')->assertSee('Tin liên quan');
    }

    private function member(string $name): User
    {
        return User::factory()->create(['name' => $name, 'full_name' => $name, 'status' => 1]);
    }

    private function addArticle(int $id, string $title, string $slug, int $status): void
    {
        DB::table('blogs')->insert([
            'id' => $id,
            'title' => $title,
            'slug' => $slug,
            'status' => $status,
            'admin_id' => 1,
            'blog_category_id' => 1,
            'logo' => '/images/cover.webp',
            'short_description' => 'Thông tin &amp; cập nhật đội bóng.',
            'content' => '<p><img src="/images/cover.webp" alt=""></p><h1>Nội dung</h1><p>Thông tin chính thức.</p><img src="/images/inside.webp" alt="">',
            'created_at' => '2026-10-09 10:00:00',
            'updated_at' => '2026-10-09 13:00:00',
        ]);
    }
}
