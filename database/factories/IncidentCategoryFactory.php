<?php

namespace Database\Factories;

use App\Models\RiskType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IncidentCategory>
 */
class IncidentCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'risk_type_id' => RiskType::factory(),
            'key' => fake()->unique()->slug(2),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
