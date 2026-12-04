<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@shoeshop.com'],
            [
                'name' => 'kheni',
                'role' => 'admin',
                'is_admin' => true,
                'password' => Hash::make('admin123'),
            ]
        );
        if ($admin->name !== 'kheni') {
            $admin->update(['name' => 'kheni']);
        }

        // Create Demo Customer User
        User::firstOrCreate(
            ['email' => 'user@shoeshop.com'],
            [
                'name' => 'John Customer',
                'role' => 'customer',
                'is_admin' => false,
                'password' => Hash::make('password'),
            ]
        );
        $men = Category::create(['name' => "Men's Shoes", 'slug' => 'mens-shoes']);
        $women = Category::create(['name' => "Women's Shoes", 'slug' => 'womens-shoes']);
        $kids = Category::create(['name' => "Kids' Shoes", 'slug' => 'kids-shoes']);
        $sports = Category::create(['name' => 'Sports', 'slug' => 'sports']);

        $products = [
            ['category_id' => $men->id, 'name' => 'Nike Air Max', 'slug' => 'nike-air-max', 'description' => 'Classic Nike Air Max sneakers for men. Comfortable and stylish.', 'price' => 3999, 'stock' => 50, 'brand' => 'Nike', 'sizes' => '6,7,8,9,10,11', 'featured' => true, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600'],
            ['category_id' => $men->id, 'name' => 'Adidas Ultraboost', 'slug' => 'adidas-ultraboost', 'description' => 'Premium running shoes with Boost technology.', 'price' => 4999, 'stock' => 30, 'brand' => 'Adidas', 'sizes' => '7,8,9,10,11', 'featured' => true, 'image' => 'https://images.unsplash.com/photo-1582588678413-dbf45f4823e9?w=600'],
            ['category_id' => $men->id, 'name' => 'Puma RS-X', 'slug' => 'puma-rs-x', 'description' => 'Bold and chunky sneakers from Puma.', 'price' => 2999, 'stock' => 40, 'brand' => 'Puma', 'sizes' => '6,7,8,9,10', 'featured' => false, 'image' => 'https://images.unsplash.com/photo-1575537302964-96cd47c06b1b?w=600'],
            ['category_id' => $women->id, 'name' => 'Nike React', 'slug' => 'nike-react-women', 'description' => 'Lightweight and responsive women running shoes.', 'price' => 3499, 'stock' => 35, 'brand' => 'Nike', 'sizes' => '4,5,6,7,8', 'featured' => true, 'image' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600'],
            ['category_id' => $women->id, 'name' => 'Adidas Stan Smith', 'slug' => 'adidas-stan-smith', 'description' => 'Iconic white tennis shoes for women.', 'price' => 2799, 'stock' => 45, 'brand' => 'Adidas', 'sizes' => '4,5,6,7,8', 'featured' => false, 'image' => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600'],
            ['category_id' => $kids->id, 'name' => 'Nike Kids Air', 'slug' => 'nike-kids-air', 'description' => 'Fun and colorful shoes for kids.', 'price' => 1999, 'stock' => 60, 'brand' => 'Nike', 'sizes' => '1,2,3,4,5', 'featured' => false, 'image' => '/images/products/nike_kids_air.jpg'],
            ['category_id' => $sports->id, 'name' => 'Asics Gel-Nimbus', 'slug' => 'asics-gel-nimbus', 'description' => 'Professional running shoes with gel cushioning.', 'price' => 5499, 'stock' => 20, 'brand' => 'Asics', 'sizes' => '7,8,9,10,11', 'featured' => true, 'image' => 'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?w=600'],
            ['category_id' => $sports->id, 'name' => 'New Balance 990', 'slug' => 'new-balance-990', 'description' => 'Premium comfort for all-day wear and sports.', 'price' => 6999, 'stock' => 15, 'brand' => 'New Balance', 'sizes' => '7,8,9,10,11,12', 'featured' => true, 'image' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=600'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
