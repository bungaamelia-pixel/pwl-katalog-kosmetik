<?php

namespace Database\Seeders;

use App\Models\Cosmetic;
use Illuminate\Database\Seeder;

class CosmeticSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Matte Lip Cream',     'brand' => 'Wardah', 'price' => 45000, 'image' => 'images/products/lip-cream.jpg'],
            ['name' => 'Micellar Water',      'brand' => 'Wardah', 'price' => 38000, 'image' => 'images/products/micellar-water.jpg'],
            ['name' => 'Brightening Serum',   'brand' => 'Wardah', 'price' => 75000, 'image' => 'images/products/serum.jpg'],
            ['name' => 'Cushion Foundation',  'brand' => 'Wardah', 'price' => 85000, 'image' => 'images/products/cushion.jpg'],
            ['name' => 'BB Tint',             'brand' => 'Wardah', 'price' => 40000, 'image' => 'images/products/bb-tint.jpg'],
            ['name' => 'UV Shield Sunscreen', 'brand' => 'Wardah', 'price' => 55000, 'image' => 'images/products/sunscreen.jpg'],
        ];

        foreach ($items as $item) {
            Cosmetic::create($item);
        }
    }
}