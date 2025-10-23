<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Product::class;

    public function definition(): array
    {
        $qty = $this->faker->numberBetween(0, 150);

        return [
            'category_id' => Category::first()->id, // we’ll assign later in seeder if you want
            'name'        => $this->faker->unique()->words(3, true),
            'price'       => $this->faker->randomFloat(2, 5, 3000),
            'status'      => $this->faker->randomElement(['active','stopped']),
            'stock_qty'   => $qty,
            'stock_low'   => $qty > 0 && $qty < 10,
            'stock_out'   => $qty === 0,
        ];
    }
}
