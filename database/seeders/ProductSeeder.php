<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
   
{
    Product::insert([
        [
            'name' => 'Lipstik Pinky Glow',
            'type' => 'kosmetik',
            'category' => 'lipstik',
            'price' => 75000,
            'description' => 'Lipstik warna pink lembut, tahan lama dan ringan.',
            'image' => 'lipstik1.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Serum Brightening',
            'type' => 'skincare',
            'category' => 'serum',
            'price' => 120000,
            'description' => 'Serum pencerah wajah dengan vitamin C.',
            'image' => 'serum1.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}
