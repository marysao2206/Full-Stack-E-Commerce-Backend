<?php
// database/seeders/SampleDataSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Create categories - Skip if already exist
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'fa-laptop', 'color' => '#6c5ce7'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'icon' => 'fa-plug', 'color' => '#00b894'],
            ['name' => 'Audio', 'slug' => 'audio', 'icon' => 'fa-headphones', 'color' => '#fdcb6e'],
            ['name' => 'Smartphones', 'slug' => 'smartphones', 'icon' => 'fa-mobile-alt', 'color' => '#0984e3'],
            ['name' => 'Gaming', 'slug' => 'gaming', 'icon' => 'fa-gamepad', 'color' => '#e17055'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // Product data
        $productData = [
            ['name' => 'iPhone 15 Pro', 'price' => 1099.00, 'old_price' => 1199.00, 'category_id' => 4, 'stock' => 45],
            ['name' => 'MacBook Air M2', 'price' => 948.00, 'old_price' => 1099.00, 'category_id' => 1, 'stock' => 12],
            ['name' => 'Sony WH-1000XM5', 'price' => 279.00, 'old_price' => 349.00, 'category_id' => 3, 'stock' => 28],
            ['name' => 'Apple Watch Series 9', 'price' => 399.00, 'old_price' => 499.00, 'category_id' => 2, 'stock' => 15],
            ['name' => 'Samsung Galaxy S24', 'price' => 799.00, 'category_id' => 4, 'stock' => 20],
            ['name' => 'Dell XPS 16', 'price' => 1899.00, 'category_id' => 1, 'stock' => 8],
            ['name' => 'AirPods Pro 2', 'price' => 249.00, 'old_price' => 299.00, 'category_id' => 3, 'stock' => 35],
            ['name' => 'LG OLED TV', 'price' => 1499.00, 'old_price' => 1799.00, 'category_id' => 1, 'stock' => 5],
        ];

        foreach ($productData as $data) {
            Product::firstOrCreate(
                ['slug' => Str::slug($data['name']) . '-' . Str::random(4)],
                [
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'old_price' => $data['old_price'] ?? null,
                    'category_id' => $data['category_id'],
                    'stock' => $data['stock'],
                    'description' => 'Description for ' . $data['name'],
                ]
            );
        }

        // Create orders if no orders exist
        if (Order::count() == 0) {
            $users = User::all();
            $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            
            for ($i = 0; $i < 20; $i++) {
                $user = $users->random();
                $total = rand(100, 1500);
                
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'ORD-' . Str::random(8),
                    'subtotal' => $total * 0.85,
                    'tax' => $total * 0.08,
                    'shipping' => rand(0, 15),
                    'discount' => $total * 0.07,
                    'total' => $total,
                    'status' => $statuses[array_rand($statuses)],
                    'payment_status' => ['pending', 'paid', 'failed'][rand(0, 2)],
                    'payment_method' => ['credit_card', 'paypal', 'cash'][rand(0, 2)],
                    'shipping_address' => '123 Main St, City, Country',
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);

                // Create order items
                $orderProducts = Product::inRandomOrder()->limit(rand(1, 3))->get();
                foreach ($orderProducts as $product) {
                    $quantity = rand(1, 3);
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'total' => $product->price * $quantity,
                    ]);
                }
            }
        }

        $this->command->info('✅ Sample data seeded successfully!');
        $this->command->info('🔑 Admin: admin@admin.com / password');
        $this->command->info('👤 User: user@user.com / password');
    }
}