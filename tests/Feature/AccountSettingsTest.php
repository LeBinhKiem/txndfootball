<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'cache.default' => 'array',
            'session.driver' => 'array',
        ]);
        DB::purge('sqlite');
        require_once database_path('migrations/2014_10_12_000000_create_users_table.php');
        (new \CreateUsersTable())->up();
        Cache::put('sell.site_info.v1', (object) ['logo' => '']);
    }

    public function test_account_pages_require_sign_in_and_render_private_metadata_in_each_language(): void
    {
        $profile = 'http://localhost/setting/my-profile';
        $password = 'http://localhost/en/change-password';
        $this->get($profile)->assertRedirect('http://localhost/auth/login');
        $this->get($password)->assertRedirect('http://localhost/en/auth/login');

        $user = User::factory()->create(['full_name' => 'Thành viên', 'email' => 'member@example.com', 'status' => 1]);
        $this->actingAs($user, 'user');

        $this->get($profile . '?test=1')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<link rel="canonical" href="' . $profile . '">', false)
            ->assertSee('<h1>Hồ sơ cá nhân</h1>', false)
            ->assertSee('value="member@example.com"', false);

        $this->get($password)->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<h1>Change password</h1>', false)
            ->assertSee('autocomplete="current-password"', false)
            ->assertSee('http://localhost/en/setting/my-profile');
    }

    public function test_email_update_requires_a_valid_unique_email_and_the_current_password(): void
    {
        $user = User::factory()->create(['full_name' => 'Thành viên', 'password' => Hash::make('existing password'), 'status' => 1]);
        $other = User::factory()->create(['full_name' => 'Thành viên khác']);
        $profile = 'http://localhost/setting/my-profile';
        $update = 'http://localhost/updateUser';
        $fields = ['full_name' => 'Hồ sơ đã cập nhật'];

        $this->actingAs($user, 'user')->from($profile);
        $this->post($update, $fields + ['email' => 'invalid', 'current_password' => 'existing password'])
            ->assertSessionHasErrors('email');
        $this->post($update, $fields + ['email' => $other->email, 'current_password' => 'existing password'])
            ->assertSessionHasErrors('email');
        $this->post($update, $fields + ['email' => 'new@example.com'])
            ->assertSessionHasErrors('current_password');
        $this->post($update, $fields + ['email' => 'new@example.com', 'current_password' => 'wrong password'])
            ->assertSessionHasErrors('current_password');
        $this->assertSame($user->email, $user->fresh()->email);

        $this->post($update, $fields + ['email' => $user->email])->assertRedirect($profile);
        $this->assertSame($fields['full_name'], $user->fresh()->full_name);
        $this->assertNotNull($user->fresh()->email_verified_at);

        $this->post($update, $fields + [
            'email' => 'new@example.com',
            'current_password' => 'existing password',
            'status' => 0,
        ])->assertRedirect($profile);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new@example.com',
            'email_verified_at' => null,
            'status' => 1,
        ]);
        $this->get($profile)->assertOk()->assertSee('value="new@example.com"', false);
    }

    public function test_password_validation_never_flashes_passwords_and_a_matching_password_is_saved(): void
    {
        $user = User::factory()->create(['full_name' => 'Thành viên', 'password' => Hash::make('existing password'), 'status' => 1]);
        $url = 'http://localhost/en/change-password';
        $fields = [
            'old_password' => 'existing password',
            'new_password' => ' new password ',
            'new_password_again' => 'different password',
        ];

        $this->actingAs($user, 'user')->from($url);
        $this->post($url, $fields)->assertRedirect($url)->assertSessionHasErrors('new_password_again');
        foreach (array_keys($fields) as $field) {
            $this->assertNull(session()->getOldInput($field));
        }
        $this->assertSame($user->password, $user->fresh()->password);

        $fields['new_password_again'] = $fields['new_password'];
        $this->post($url, $fields)->assertRedirect($url);
        $this->assertTrue(Hash::check($fields['new_password'], $user->fresh()->password));
    }
}
