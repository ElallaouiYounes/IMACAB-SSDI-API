<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fullname' => fake()->name(),
            'matricule' => fake()->unique()->numerify('ADM#####'),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'sub',
            'is_protected' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function super(): static
    {
        return $this->state(fn () => [
            'role' => 'super',
        ]);
    }

    public function sub(): static
    {
        return $this->state(fn () => [
            'role' => 'sub',
        ]);
    }

}
