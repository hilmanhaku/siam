<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_registration_creates_operator_and_authenticates_user(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Operator SIAM',
            'username' => 'operator-siam',
            'email' => 'operator@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('username', 'operator-siam')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('operator', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotSame('password123', $user->password);
    }

    public function test_registration_requires_confirmed_secure_password_and_unique_account_fields(): void
    {
        User::factory()->create([
            'username' => 'existing-operator',
            'email' => 'existing@example.test',
        ]);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Operator Baru',
                'username' => 'existing-operator',
                'email' => 'existing@example.test',
                'password' => 'short',
                'password_confirmation' => 'not-the-same',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['username', 'email', 'password']);
    }

    public function test_login_authenticates_with_username_and_logout_invalidates_session(): void
    {
        $user = User::factory()->create([
            'username' => 'login-operator',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_failed_login_and_guest_protected_routes_are_rejected(): void
    {
        $user = User::factory()->create(['username' => 'protected-operator']);

        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('mahasiswa.index'))->assertRedirect(route('login'));
        $this->get(route('data-program-studi'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_are_redirected_away_from_guest_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('login'))->assertRedirect(route('dashboard'));
        $this->get(route('register'))->assertRedirect(route('dashboard'));
    }
}
