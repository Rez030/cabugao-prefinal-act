<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomTypeFactory extends Factory
{
    protected $model = RoomType::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Deluxe', 'Standard', 'Suite', 'Family']),
            'description' => $this->faker->sentence(),
            'base_price' => $this->faker->randomFloat(2, 90, 250),
            'max_occupancy' => $this->faker->numberBetween(1, 4),
        ];
    }
}
