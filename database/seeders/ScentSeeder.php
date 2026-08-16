<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scent;

class ScentSeeder extends Seeder
{
    public function run()
    {
        $scents = [
            ['name' => 'Vanilla', 'description' => 'Sweet and warm vanilla scent'],
            ['name' => 'Sandalwood', 'description' => 'Rich and woody sandalwood aroma'],
            ['name' => 'Agarwood', 'description' => 'Luxurious and deep agarwood fragrance'],
            ['name' => 'Black Currant', 'description' => 'Fruity and tart black currant note'],
            ['name' => 'Patchouli', 'description' => 'Earthy and musky patchouli essence'],
            ['name' => 'Musk', 'description' => 'Warm and sensual musk undertone'],
            ['name' => 'Amber', 'description' => 'Sweet and resinous amber accord'],
            ['name' => 'Mandarine', 'description' => 'Fresh and zesty mandarine citrus'],
            ['name' => 'Tobacco', 'description' => 'Rich and smoky tobacco leaf'],
            ['name' => 'Citrus', 'description' => 'Bright and refreshing citrus blend']
        ];

        foreach ($scents as $scent) {
            Scent::create($scent);
        }
    }
} 