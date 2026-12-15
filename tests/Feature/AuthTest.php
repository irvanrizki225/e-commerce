<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_displayed(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk');
    }

    public function test_user_can_login_and_view_account(): void
    {
        $user = User::factory()->create([
            'email' => 'demo@bangunku.id',
            'password' => Hash::make('password'),
        ]);

        $this->post(route('login'), [
            'email' => 'demo@bangunku.id',
            'password' => 'password',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('account'))->assertOk()->assertSee($user->name);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'demo@bangunku.id',
            'password' => Hash::make('password'),
        ]);

        $this->post(route('login'), [
            'email' => 'demo@bangunku.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_register(): void
    {
        $this->post(route('register'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@contoh.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'baru@contoh.id']);
    }

    public function test_guest_is_redirected_from_account_to_login(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
    }
}
