<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDashboardFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_database_order_stats_and_customer_navigation(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $activeOrder = $this->createOrder($customer, 'processing', 1200);
        $this->createOrderItem($activeOrder, $product, 2);
        $this->createOrder($customer, 'delivered', 800);
        $this->createOrder($customer, 'cancelled', 500);

        $response = $this->actingAs($customer)
            ->withSession(['cart' => ['one' => ['quantity' => 2], 'two' => ['quantity' => 1]]])
            ->get(route('customer.dashboard'));

        $response->assertOk()
            ->assertSee('Welcome back, Test Customer!')
            ->assertSee('Total Orders')
            ->assertSee('3')
            ->assertSee('2,000')
            ->assertSee('Active Orders')
            ->assertSee('Recent Orders')
            ->assertSee('Track Order')
            ->assertSee('My Wishlist')
            ->assertSee('My Shopping Cart')
            ->assertSee('Runner Shoe')
            ->assertSee('UK 8');
    }

    public function test_customer_can_add_and_remove_products_from_wishlist(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $this->actingAs($customer)
            ->post(route('wishlist.store', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Runner Shoe')
            ->assertSee('Add to Cart');

        $this->delete(route('wishlist.destroy', $product))
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_customer_can_add_a_recommended_product_to_the_cart(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $response = $this->actingAs($customer)
            ->post(route('cart.add', $product), [
                'size' => '8',
                'quantity' => 1,
            ])
            ->assertRedirect();

        $response->assertSessionHas('cart', function (array $cart) use ($product): bool {
            return isset($cart[$product->id . '_8'])
                && $cart[$product->id . '_8']['quantity'] === 1;
        });
    }

    public function test_dashboard_and_order_list_show_empty_states_without_orders(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee("You haven't placed any orders yet", false)
            ->assertSee('New styles are on the way');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee("You haven't placed any orders yet", false);
    }

    public function test_customer_can_only_track_their_own_orders(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer('other@example.com');
        $product = $this->createProduct();
        $ownOrder = $this->createOrder($customer, 'shipped', 1200);
        $this->createOrderItem($ownOrder, $product, 1);
        $otherOrder = $this->createOrder($otherCustomer, 'pending', 900);

        $this->actingAs($customer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Runner Shoe');

        $this->get(route('orders.track', $ownOrder))
            ->assertOk()
            ->assertSee('Track Order #' . $ownOrder->id)
            ->assertSee('Shipped');

        $this->get(route('orders.track', $otherOrder))
            ->assertNotFound();
    }

    public function test_admin_is_redirected_away_from_customer_dashboard_and_wishlist(): void
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'is_admin' => true,
            'password' => 'secret123',
        ]);

        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('wishlist.index'))
            ->assertRedirect(route('admin.dashboard'));
    }

    private function createCustomer(string $email = 'customer@example.com'): User
    {
        return User::create([
            'name' => 'Test Customer',
            'email' => $email,
            'role' => 'customer',
            'is_admin' => false,
            'password' => 'secret123',
        ]);
    }

    private function createProduct(): Product
    {
        $category = Category::create([
            'name' => 'Running Shoes',
            'slug' => 'running-shoes',
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Runner Shoe',
            'slug' => 'runner-shoe',
            'description' => 'Comfortable running shoe.',
            'price' => 1200,
            'stock' => 12,
            'image' => '/images/login-shoe.jpg',
            'brand' => 'ShoeShop',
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
