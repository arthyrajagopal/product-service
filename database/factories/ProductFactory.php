<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
        $images = ['iphone.jpg','samsung.jpg','macbook.jpg','pixel.jpg','watch.jpg'];

        return [
            'name' => $this->faker->word() . ' ' . $this->faker->numberBetween(1, 100),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(50, 2000),
            'sku' => strtoupper($this->faker->bothify('???###')),
            'image' => $this->faker->randomElement($images), // ✅ just random filenames
            'availability' => $this->faker->boolean(),
        ];
    }
}