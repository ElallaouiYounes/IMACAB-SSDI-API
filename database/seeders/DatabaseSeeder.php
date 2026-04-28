<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->super()->create([
            'fullname' => 'Imacab Director',
            'matricule' => 'IM00000000',
            'email' => 'imacab.director@imacab.ma',
            'is_protected' => true,
            'password' => 'Director.imacab0000',
        ]);

        User::factory()->super()->create([
            'fullname' => 'Ahmad Rafiki',
            'matricule' => 'IM20240908',
            'email' => 'ahmad.rafiki@imacab.ma',
            'password' => 'Rafiki2024',
        ]);

        User::factory()->sub()->create([
            'fullname' => 'Said Mazoun',
            'matricule' => 'IM20220128',
            'email' => 'said.mazoun@imacab.ma',
            'password' => 'Mazoun2022',
        ]);

        User::factory(3)->sub()->create();

        $this->call([
             EmployeeSeeder::class,
        ]);

        $this->call([
            RiskTypeSeeder::class,
            IncidentCategorySeeder::class,
            IncidentItemSeeder::class,
            ZoneSeeder::class,
        ]);
    }
}
