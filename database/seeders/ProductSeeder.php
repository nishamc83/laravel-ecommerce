<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'price' => 75000, 'description' => 'High performance laptop'],
            ['name' => 'Smartphone', 'price' => 25000, 'description' => 'Latest model smartphone'],
            ['name' => 'Headphones', 'price' => 2000, 'description' => 'Noise-cancelling headphones'],
            ['name' => 'Smartwatch', 'price' => 5000, 'description' => 'Fitness tracking smartwatch'],
            ['name' => 'Tablet', 'price' => 18000, 'description' => 'Portable and lightweight tablet'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
