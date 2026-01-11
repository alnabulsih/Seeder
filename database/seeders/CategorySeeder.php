<?php

namespace Database\Seeders;
use App\Models\Category;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices',
            ],
            [
                'name' => 'Clothes',
                'description' => 'Fashion and wear',
            ],
            [
                'name' => 'Books',
                'description' => 'Educational and novels',
            ],
        ]);
    }
}
