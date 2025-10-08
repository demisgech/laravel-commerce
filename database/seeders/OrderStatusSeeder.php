<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentStatus = ['pending', 'processing', 'shipped', 'delivered', 'completed', 'canceled'];
        foreach ($paymentStatus as $status) {
            OrderStatus::factory()->create(["name" => $status]);
        }
    }
}
