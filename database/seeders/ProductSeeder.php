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
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'iPhone',
                'price' => 999.99,
                'stock' => 10,
                'category_id' => 1
            ],
            [
                'name' => 'T-Shirt',
                'price' => 25.50,
                'stock' => 50,
                'category_id' => 2
            ],
            [
                'name' => 'Laravel Book',
                'price' => 40.00,
                'stock' => 20,
                'category_id' => 3
            ],
        ]);
    }
}
