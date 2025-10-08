<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->word(),
            'description' => $this->faker->text(),
            'slug' => $this->faker->slug(),
            'unit_price' => $this->faker->randomFloat(max:1000),
            'quantity' => $this->faker->randomNumber(),
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}
