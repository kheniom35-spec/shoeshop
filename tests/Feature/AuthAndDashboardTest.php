<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_login_page_renders_with_customer_registration_link(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Welcome Back!');
        $response->assertSee('Register Now');
        $response->assertSee('Remember my account');
        $response->assertSee('Forgot Password?');
    }

    public function test_admin_login_page_renders_without_register_or_create_account_options(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Admin Login');
        $response->assertSee('ShoeShop Admin Panel');
        $response->assertSee('Sign In');
        $response->assertSee('Back to Website');

        // Ensure NO customer registration or create account options exist on Admin Login page
        $response->assertDontSee('Register Now');
        $response->assertDontSee('Create Account');
        $response->assertDontSee('Create an account');
        $response->assertDontSee("Don't have an account?");
    }

    public function test_customer_login_opens_customer_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'role' => 'customer',
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($customer);
        $response->assertRedirect(route('customer.dashboard'));

        $dashboardResponse = $this->actingAs($customer)->get(route('customer.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Customer Dashboard');
        $dashboardResponse->assertSee('Test Customer');
    }

    public function test_admin_login_opens_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_admin' => true,
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));

        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard');
    }

    public function test_admin_cannot_sign_in_through_customer_login_page(): void
    {
        User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_admin' => true,
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $response->assertSessionHasInput('email', 'admin@example.com');
    }

    public function test_customer_cannot_sign_in_through_admin_login_page(): void
    {
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'role' => 'customer',
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'user@example.com',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_guest_and_customer_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $customer = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'role' => 'customer',
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_logout_redirects_customer_to_user_login_and_admin_to_admin_login(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer2@example.com',
            'role' => 'customer',
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($customer)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin2@example.com',
            'role' => 'admin',
            'is_admin' => true,
            'password' => Hash::make('admin123'),
        ]);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('admin.login'));
    }
}
