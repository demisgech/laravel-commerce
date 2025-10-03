<?php

namespace Database\Factories;

use App\Models\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentStatusFactory extends Factory
{
    protected $model = PaymentStatus::class;

    public function definition(): array
    {
        $paymentStatus = ['pending', 'processing', 'completed', 'canceled'];

        return [
            'name' => $this->faker->randomElement($paymentStatus),
        ];
    }
}
