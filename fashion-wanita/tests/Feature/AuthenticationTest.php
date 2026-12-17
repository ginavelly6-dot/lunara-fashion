<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guests_are_redirected_to_login_before_opening_store_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('pos.index'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke LUNARA');
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'owner-'.uniqid().'@example.test',
            'password' => 'secret-password-123',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret-password-123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $user = User::factory()->create([
            'email' => 'owner-'.uniqid().'@example.test',
            'password' => 'secret-password-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_first_admin_can_be_created_once_when_no_account_exists(): void
    {
        User::query()->delete();

        $this->get(route('login'))->assertOk()->assertSee(route('setup'));
        $this->get(route('setup'))->assertOk()->assertSee('Buat akun admin');

        $this->post(route('setup.store'), [
            'name' => 'Lunara Owner',
            'email' => 'owner-'.uniqid().'@example.test',
            'password' => 'strong-password-123',
            'password_confirmation' => 'strong-password-123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseCount('users', 1);
        $this->post(route('logout'));
        $this->get(route('setup'))->assertRedirect(route('login'));
    }
}
