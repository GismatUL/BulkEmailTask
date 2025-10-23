<?php

namespace Database\Factories;

use App\Models\UserProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserProduct>
 */
class UserProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = UserProduct::class;

    public function definition(): array
    {
        return [
            'user_id'    => null,
            'product_id' => null,
            'relation'   => $this->faker->randomElement(['purchased','wishlisted','subscribed']),
        ];
    }
}
