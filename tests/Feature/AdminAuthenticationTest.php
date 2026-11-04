<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_accounts_hash_and_hide_their_passwords(): void
    {
        $admin = Admin::factory()->create([
            'password' => 'plain-text-password',
        ]);

        $this->assertTrue(Hash::check('plain-text-password', $admin->password));
        $this->assertArrayNotHasKey('password', $admin->toArray());
    }

    public function test_initial_admin_can_be_created_from_seed_configuration(): void
    {
        config()->set('admin.initial', [
            'name' => 'Admin inicial',
            'email' => 'initial-admin@example.com',
            'password' => 'strong-admin-password',
        ]);

        $this->seed(AdminSeeder::class);

        $admin = Admin::query()->where('email', 'initial-admin@example.com')->firstOrFail();

        $this->assertSame('Admin inicial', $admin->name);
        $this->assertTrue(Hash::check('strong-admin-password', $admin->password));
    }

    public function test_admin_can_log_in_and_view_the_dashboard(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Admin de teste',
            'email' => 'admin@example.com',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirectToRoute('admin.dashboard')
            ->assertSessionHas('status', 'Login administrativo realizado com sucesso.');

        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Olá, Admin de teste')
            ->assertSee('Funcionários cadastrados')
            ->assertSee('admin@example.com');
    }

    public function test_admin_login_rejects_incorrect_credentials(): void
    {
        $admin = Admin::factory()->create();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirectToRoute('admin.login')
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_guest_is_redirected_to_admin_login_from_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirectToRoute('admin.login');
    }

    public function test_authenticated_regular_users_are_forbidden_from_the_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertGuest('admin');
    }

    public function test_regular_user_credentials_cannot_authenticate_as_an_admin(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_regular_user_can_still_log_in_with_the_web_guard(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirectToRoute('inicio');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_admin_logout_invalidates_the_session_and_prevents_reuse(): void
    {
        $admin = Admin::factory()->create();
        $oldCsrfToken = 'previous-csrf-token';

        $this->actingAs($admin, 'admin')
            ->withSession([
                '_token' => $oldCsrfToken,
                'sensitive_value' => 'must be cleared',
            ])
            ->post(route('admin.logout'))
            ->assertRedirectToRoute('admin.login')
            ->assertSessionHas('status', 'Sessão administrativa encerrada com sucesso.')
            ->assertSessionMissing('sensitive_value');

        $this->assertGuest('admin');
        $this->assertNotSame($oldCsrfToken, session()->token());

        $this->get(route('admin.dashboard'))
            ->assertRedirectToRoute('admin.login');
    }

    public function test_unauthenticated_json_request_gets_unauthorized_response(): void
    {
        $this->getJson(route('admin.dashboard'))
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');
    }
}
