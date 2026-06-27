<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // First, clean existing data
        $this->cleanDatabase();

        // Then seed fresh data
        $this->seedUsers();
        $this->seedCategories();
        $this->seedProducts();
    }

    private function cleanDatabase()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Truncate tables in correct order
        $tables = ['carts', 'wishlists', 'order_items', 'reviews', 'orders', 'products', 'categories', 'users'];
        foreach ($tables as $table) {
            if (DB::table($table)->exists()) {
                DB::table($table)->truncate();
                $this->command->info("Truncated: $table");
            }
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function seedUsers()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'User',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        $this->command->info('Users seeded successfully!');
    }

    private function seedCategories()
    {
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic devices and gadgets'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion and apparel'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Books and publications'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Home and garden products'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categories seeded successfully!');
    }

    private function seedProducts()
    {
        $products = [
            [
                'category_id' => 1,
                'name' => 'Smartphone X',
                'slug' => 'smartphone-x',
                'description' => 'Latest smartphone with amazing features',
                'price' => 699.99,
                'stock' => 50,
                'image' => 'smartphone.jpg'
            ],
            [
                'category_id' => 1,
                'name' => 'Laptop Pro',
                'slug' => 'laptop-pro',
                'description' => 'Professional laptop for work and gaming',
                'price' => 1299.99,
                'stock' => 30,
                'image' => 'laptop.jpg'
            ],
            [
                'category_id' => 2,
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-tshirt',
                'description' => 'Comfortable cotton t-shirt',
                'price' => 24.99,
                'stock' => 100,
                'image' => 'tshirt.jpg'
            ],
            [
                'category_id' => 3,
                'name' => 'Programming Book',
                'slug' => 'programming-book',
                'description' => 'Learn programming from scratch',
                'price' => 49.99,
                'stock' => 75,
                'image' => 'book.jpg'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Products seeded successfully!');
    }
}