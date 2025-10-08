<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition(): array
    {
        return [
            "user_id" => User::inRandomOrder()->value('id'),
            "street" => $this->faker->streetName(),
            "city" => $this->faker->city(),
            "country" => $this->faker->country(),
            "zip" => $this->faker->postcode(),
            "state" => $this->faker->streetSuffix(),
        ];
    }
}
