<?php

namespace Database\Factories;

use App\Models\IncidentCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IncidentItem>
 */
class IncidentItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'incident_category_id' => IncidentCategory::factory(),
            'key' => fake()->unique()->slug(2),
            'icon' => 'CircleHelp',
            'priority' => 'medium',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
