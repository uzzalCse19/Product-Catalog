<?php
// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a test user exists (avoid duplicate insertion on repeated seeds)
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Create products for the test user
        Product::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        // Create some random products
        Product::factory()->count(10)->create();
    }
}