<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200)
            ->assertDontSee('Ieșire din cont')
            ->assertDontSee('Conectat ca');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_admin_can_access_both_dashboards_and_gets_admin_by_default(): void
    {
        config(['quiz.admin_email' => 'admin@example.test']);
        $admin = User::factory()->create(['email' => 'admin@example.test']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Bine ai revenit, '.$admin->name);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dashboard admin')
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertSee('Profilul meu')
            ->assertSee('href="'.route('dashboard').'"', false);
    }

    public function test_unverified_users_can_access_the_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Conectat ca')
            ->assertSee('Ieșire din cont')
            ->assertSee($user->name)
            ->assertSee('href="'.route('dashboard').'"', false);
    }

    public function test_unverified_users_can_login_and_reach_the_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->followingRedirects()
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertSee('Bine ai revenit, '.$user->name);

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
