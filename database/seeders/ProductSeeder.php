<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Spiced Drift',
            'description' => 'A luxurious fragrance with:
            Top notes: Grapefruit, Coriander, Basil
            Middle notes: Ginger, Cardamon, Orange Blossom
            Base notes: Amber, Tobacco, Cedar
            
            A sophisticated blend that opens with fresh citrus and aromatic herbs, evolves into a spicy heart, and settles into a warm, rich base.',
            'price' => 129.99,
            'photo' => 'products/spiced-drift.jpg'
        ]);
    }
} 