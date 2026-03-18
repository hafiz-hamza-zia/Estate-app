<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'       => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'type'        => fake()->randomElement(['house', 'apartment', 'shop', 'plot']),
            'status'      => fake()->randomElement(['for_sale', 'for_rent']),
            'price'       => fake()->numberBetween(500000, 50000000),
            'city'        => fake()->randomElement(['Lahore', 'Karachi', 'Islamabad', 'Peshawar']),
            'address'     => fake()->address(),
            'area'        => fake()->numberBetween(3, 20) . ' Marla',
            'bedrooms'    => fake()->numberBetween(1, 6),
            'bathrooms'   => fake()->numberBetween(1, 4),
            'image'       => null,
        ];
    }
}