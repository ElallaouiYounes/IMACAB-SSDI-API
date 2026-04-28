<?php

namespace Database\Factories;

use App\Models\RiskType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiskType>
 */
class RiskTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            return [
            'key' => fake()->unique()->slug(2),
            'icon' => 'CircleHelp',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
