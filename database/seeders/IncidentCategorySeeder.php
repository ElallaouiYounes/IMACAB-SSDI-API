<?php

namespace Database\Seeders;

use App\Models\IncidentCategory;
use App\Models\RiskType;
use Illuminate\Database\Seeder;

class IncidentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['risk_type_key' => 'electrical', 'key' => 'wiring', 'sort_order' => 1, 'fr' => 'Câblage', 'en' => 'Wiring'],
            ['risk_type_key' => 'electrical', 'key' => 'electrical_cabinets', 'sort_order' => 2, 'fr' => 'Armoires Électriques', 'en' => 'Electrical Cabinets'],
            ['risk_type_key' => 'electrical', 'key' => 'power_supply', 'sort_order' => 3, 'fr' => 'Alimentation', 'en' => 'Power Supply'],
            ['risk_type_key' => 'electrical', 'key' => 'other_electrical', 'sort_order' => 4, 'fr' => 'Autre', 'en' => 'Other'],
        ];

        foreach ($categories as $data) {
            $riskType = RiskType::where('key', $data['risk_type_key'])->firstOrFail();

            $category = IncidentCategory::updateOrCreate(
                ['key' => $data['key']],
                [
                    'risk_type_id' => $riskType->id,
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );

                foreach (['fr', 'en'] as $locale) {
                    $category->translations()->updateOrCreate(
                        ['locale' => $locale],
                        ['name' => $data[$locale]]
                    );
                }
        }
    }
}
