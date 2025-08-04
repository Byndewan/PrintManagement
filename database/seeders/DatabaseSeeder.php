<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Admin Super',
            'email' => 'admin@print.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Operator User
        User::create([
            'name' => 'Operator Super',
            'email' => 'operator@printshop.com',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        Product::create([
            'name' => '2R Photo Print',
            'format' => '2R (2.5" x 3.5")',
            'price' => 3000,
            'estimate_time' => '30 minutes',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'A4 Color Print',
            'format' => 'A4 (8.27" x 11.69")',
            'price' => 2.500,
            'estimate_time' => '15 minutes',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'A3 Poster Print',
            'format' => 'A3 (11.69" x 16.54")',
            'price' => 5000,
            'estimate_time' => '1 hour',
            'is_active' => true,
        ]);
    }
}
