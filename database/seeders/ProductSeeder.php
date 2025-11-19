<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Fries (normal product with direct price)
        Product::create([
            'name' => 'Fries',
            'description' => 'Special fries',
            'price' => 80,
            'is_schedulable' => true,
            'start_date' => '2025-11-01',
            'end_date' => '2025-11-20',
            'allowed_days' => json_encode(['sun','mon','tue']),
        ]);

        // Pizza with multiple sizes
        $pizza = Product::create([
            'name' => 'Pizza',
            'description' => 'Pizza',
            'is_schedulable' => false,
            'price' => null, // optional
        ]);

        $pizza->sizes()->createMany([
            ['size' => 'Small', 'price' => 150],
            ['size' => 'Medium', 'price' => 250],
            ['size' => 'Large', 'price' => 350],
        ]);
    }
}
