<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_database_metrics_and_displays_store_insights(): void
    {
        $admin = $this->createUser('admin@example.com', 'admin');
        $customer = $this->createUser('customer@example.com', 'customer');
        $product = $this->createProduct('Trail Runner', 'trail-runner');

        $pending = $this->createOrder($customer, 'pending', 1200);
        $this->createOrderItem($pending, $product, 2);
        $shipped = $this->createOrder($customer, 'shipped', 1800);
        $this->createOrderItem($shipped, $product, 3);
        $this->createOrder($customer, 'delivered', 900);
        $this->createOrder($customer, 'cancelled', 500);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Hello, Test User')
            ->assertSee('Total Orders')
            ->assertSee('Pending')
            ->assertSee('Dispatched')
            ->assertSee('Delivered')
            ->assertSee('3,900.00')
            ->assertSee('New this month: 1')
            ->assertSee('Trail Runner')
            ->assertSee('Recent Orders')
            ->assertSee('data-chart-mode="sales"', false)
            ->assertSee('data-chart-mode="orders"', false);
    }

    public function test_admin_dashboard_shows_empty_states_when_store_has_no_orders(): void
    {
        $admin = $this->createUser('admin@example.com', 'admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('No orders to show yet.')
            ->assertSee('No sales yet')
            ->assertSee('Total Revenue')
            ->assertSee('Customers');
    }

    public function test_admin_header_search_filters_products_by_name_or_brand(): void
    {
        $admin = $this->createUser('admin@example.com', 'admin');
        $this->createProduct('Trail Runner', 'trail-runner', 'Northstar');
        $this->createProduct('City Sneaker', 'city-sneaker', 'Other Brand');

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['search' => 'Northstar']))
            ->assertOk()
            ->assertSee('Trail Runner')
            ->assertDontSee('City Sneaker');
    }

    public function test_admin_product_and_order_management_pages_still_render(): void
    {
        $admin = $this->createUser('admin@example.com', 'admin');

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Products')
            ->assertSee('Sign Out');

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Add Product');

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Orders');
    }

    private function createUser(string $email, string $role): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Test User' : 'Customer',
            'email' => $email,
            'role' => $role,
            'is_admin' => $role === 'admin',
            'password' => 'secret123',
        ]);
    }

    private function createProduct(string $name, string $slug, string $brand = 'ShoeShop'): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'running-shoes'],
            ['name' => 'Running Shoes']
        );

        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'description' => 'Comfortable footwear.',
            'price' => 1400,
            'stock' => 10,
            'image' => '/images/login-shoe.jpg',
            'brand' => $brand,
            'sizes' => '7,8,9',
            'featured' => true,
        ]);
    }

    private function createOrder(User $customer, string $status, float $total): Order
    {
        return Order::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '1234567890',
            'address' => 'Test address',
            'total' => $total,
            'status' => $status,
        ]);
    }

    private function createOrderItem(Order $order, Product $product, int $quantity): OrderItem
    {
        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'size' => '8',
        ]);
    }
}
