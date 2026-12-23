<?php

namespace Database\Seeders;

use App\Models\{User, Category, Product};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
   public function run(): void
{
    User::updateOrCreate(
        ['email' => 'admin@example.com'],
        ['name' => 'Administrator', 'password' => Hash::make('password123'), 'role' => 'admin', 'is_active' => true]
    );

    User::updateOrCreate(
        ['email' => 'customer@example.com'],
        ['name' => 'Test Customer', 'password' => Hash::make('password123'), 'role' => 'customer', 'phone' => '012345678', 'is_active' => true]
    );

    $cat = Category::firstOrCreate(['slug' => 'general'], ['name' => 'General']);

    foreach (range(1, 8) as $i) {
        Product::firstOrCreate(['slug' => "product-$i"], [
            'category_id' => $cat->id,
            'name'        => "Product $i",
            'description' => "ពិពណ៌នាផលិតផល $i",
            'price'       => rand(5, 100),
            'stock'       => 20,
        ]);
    }
}
}