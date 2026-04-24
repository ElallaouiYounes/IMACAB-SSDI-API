<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::factory()->create([
            'fullname' => 'Youssef El Amrani',
            'matricule' => 'IM20220001',
            'is_active' => true,
        ]);

        Employee::factory()->create([
            'fullname' => 'Sara Ait Ali',
            'matricule' => 'IM20220002',
            'is_active' => true,
        ]);

        Employee::factory()->inactive()->create([
            'fullname' => 'Zakaria Sadik',
            'matricule' => 'IM20219999',
        ]);
    }
}
