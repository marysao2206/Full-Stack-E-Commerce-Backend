<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@shopiyo.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@shopiyo.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Create test user
        User::updateOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Test User',
                'email' => 'user@user.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin: admin@shopiyo.com / password');
        $this->command->info('User: user@user.com / password');
    }
}