<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_user_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Customer Dashboard')
            ->assertSee($user->name);
    }

    public function test_authenticated_user_can_view_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'is_admin' => true]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Admin Dashboard');
    }

    public function test_regular_user_cannot_view_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/dashboard');
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_root_redirects_to_role_dashboard_when_authenticated(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_admin' => false]);
        $admin = User::factory()->create(['role' => 'admin', 'is_admin' => true]);

        $this->actingAs($customer)
            ->get('/')
            ->assertRedirect('/dashboard');

        $this->actingAs($admin)
            ->get('/')
            ->assertRedirect('/admin');
    }

    public function test_admin_role_logs_in_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'role-admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin');
    }

    public function test_customer_can_register_from_role_selector(): void
    {
        $this->post('/register', [
            'name' => 'Customer One',
            'email' => 'customer-one@example.com',
            'role' => 'customer',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'customer-one@example.com',
            'role' => 'customer',
            'is_admin' => false,
        ]);
    }

    public function test_admin_can_register_from_role_selector(): void
    {
        $this->post('/register', [
            'name' => 'Admin One',
            'email' => 'admin-one@example.com',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/admin');

        $this->assertDatabaseHas('users', [
            'email' => 'admin-one@example.com',
            'role' => 'admin',
            'is_admin' => true,
        ]);
    }
}
