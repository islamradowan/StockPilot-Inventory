<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            'Wireless Mouse',
            'USB Keyboard',
            'HDMI Cable',
            'Laptop Stand',
            'Phone Charger',
            'Cotton T-Shirt',
            'Denim Jeans',
            'Running Shoes',
            'Backpack',
            'Water Bottle',
            'Coffee Mug',
            'Notebook',
            'Pen',
            'Desk Lamp',
            'Headphones',
            'Yoga Mat',
            'Dumbbell Set',
            'Basketball',
            'Tennis Racket',
            'Bicycle Helmet'
        ];

        return [
            'category_id' => \App\Models\Category::factory(),
            'supplier_id' => \App\Models\Supplier::factory(),
            'name' => $this->faker->unique()->randomElement($products),
            'sku' => $this->faker->unique()->ean8,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'quantity' => $this->faker->numberBetween(0, 100),
            'min_stock_level' => $this->faker->numberBetween(5, 20),
        ];
    }
}
