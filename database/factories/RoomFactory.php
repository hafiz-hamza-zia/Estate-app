<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id'  => Property::factory(),
            'room_type'    => fake()->randomElement(['bedroom', 'bathroom', 'kitchen', 'lounge', 'other']),
            'room_size'    => fake()->numberBetween(100, 500) . ' sqft',
            'floor_number' => fake()->numberBetween(0, 3),
            'description'  => fake()->sentence(),
        ];
    }
}