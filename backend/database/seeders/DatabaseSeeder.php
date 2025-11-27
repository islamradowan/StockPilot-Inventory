<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@stockpilot.com',
            'password' => bcrypt('password'),
        ]);

        // Create Categories and Suppliers
        $categories = \App\Models\Category::factory(5)->create();
        $suppliers = \App\Models\Supplier::factory(5)->create();

        // Create Products
        $products = \App\Models\Product::factory(20)->recycle($categories)->recycle($suppliers)->create();

        // Create Transactions
        \App\Models\StockTransaction::factory(50)->recycle($user)->recycle($products)->create();
    }
}
