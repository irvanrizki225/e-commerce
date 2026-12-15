<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
    }

    public function test_admin_can_view_user_list_with_filters(): void
    {
        User::factory()->create(['name' => 'Pelanggan Satu']);
        User::factory()->inactive()->create(['name' => 'Pelanggan Nonaktif']);

        $this->actingAs($this->admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Kelola Pengguna')
            ->assertSee('Pelanggan Satu');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['status' => 'nonaktif']))
            ->assertOk()
            ->assertSee('Pelanggan Nonaktif')
            ->assertDontSee('Pelanggan Satu');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['peran' => 'admin']))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertDontSee('Pelanggan Satu');
    }

    public function test_regular_user_cannot_manage_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [])->assertForbidden();
    }

    public function test_admin_can_create_customer_and_admin_users(): void
    {
        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@contoh.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'baru@contoh.id', 'is_admin' => false, 'is_active' => true,
        ]);

        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Admin Kedua',
            'email' => 'admin2@contoh.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin2@contoh.id', 'is_admin' => true, 'is_active' => true,
        ]);
    }

    public function test_admin_can_update_user_and_reset_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password-lama')]);

        $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => 'Nama Diubah',
            'email' => $user->email,
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
            'is_admin' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Nama Diubah', $user->name);
        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }

    public function test_password_is_optional_when_updating_user(): void
    {
        $user = User::factory()->create(['password' => Hash::make('tetap-sama')]);

        $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'is_admin' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('tetap-sama', $user->fresh()->password));
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create([
            'email' => 'nonaktif@contoh.id',
            'password' => Hash::make('password'),
        ]);

        $this->post(route('login'), [
            'email' => 'nonaktif@contoh.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        // Diaktifkan kembali oleh admin, lalu bisa masuk.
        $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-active', $user))->assertRedirect();
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_admin_cannot_deactivate_or_delete_own_account(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.users.toggle-active', $this->admin))
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_own_role_and_status_are_locked_on_update(): void
    {
        $this->actingAs($this->admin)->put(route('admin.users.update', $this->admin), [
            'name' => 'Admin Utama',
            'email' => $this->admin->email,
            'is_admin' => 0,
            'is_active' => 0,
        ])->assertRedirect(route('admin.users.index'));

        $this->admin->refresh();
        $this->assertTrue($this->admin->is_admin);
        $this->assertTrue($this->admin->is_active);
    }

    public function test_inactive_admin_cannot_access_admin_panel(): void
    {
        $inactiveAdmin = User::factory()->admin()->inactive()->create();

        $this->actingAs($inactiveAdmin)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($inactiveAdmin)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_user_with_orders_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        Order::create([
            'user_id' => $user->id,
            'number' => 'BK-TEST-USER',
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '081200000000',
            'address' => 'Jl. Pengujian No. 1',
            'payment_method' => 'transfer',
            'subtotal' => 100000,
            'shipping_fee' => 25000,
            'total' => 125000,
            'status' => 'selesai',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_can_delete_user_without_orders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
