<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;


class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Order::insert([
            [
                'order_number' => 'ORD-1001',
                'total_amount' => 999.99,
                'product_id' => 1
            ],
            [
                'order_number' => 'ORD-1002',
                'total_amount' => 25.50,
                'product_id' => 2
            ],
            [
                'order_number' => 'ORD-1003',
                'total_amount' => 40.00,
                'product_id' => 3
            ],
        ]);
    }
}
