<?php

namespace Database\Seeders;

use App\Models\RiskType;
use Illuminate\Database\Seeder;

class RiskTypeSeeder extends Seeder
{
    public function run(): void
    {
        $riskTypes = [
            ['key' => 'electrical', 'icon' => 'Zap', 'sort_order' => 1, 'fr' => 'Électrique', 'en' => 'Electrical'],
            ['key' => 'mechanical', 'icon' => 'Settings', 'sort_order' => 2, 'fr' => 'Mécanique', 'en' => 'Mechanical'],
            ['key' => 'logistics', 'icon' => 'Forklift', 'sort_order' => 3, 'fr' => 'Logistique', 'en' => 'Logistics'],
            ['key' => 'physical', 'icon' => 'BriefcaseMedical', 'sort_order' => 4, 'fr' => 'Physique', 'en' => 'Physical'],
            ['key' => 'chemical', 'icon' => 'FlaskConical', 'sort_order' => 5, 'fr' => 'Chimique', 'en' => 'Chemical'],
            ['key' => 'safety_ppe', 'icon' => 'HardHat', 'sort_order' => 6, 'fr' => 'Sécurité / EPI', 'en' => 'Safety / PPE'],
            ['key' => 'fire', 'icon' => 'Flame', 'sort_order' => 7, 'fr' => 'Incendie', 'en' => 'Fire'],
            ['key' => 'infrastructure', 'icon' => 'Building2', 'sort_order' => 8, 'fr' => 'Infrastructure', 'en' => 'Infrastructure'],
            ['key' => 'defective_equipment', 'icon' => 'Wrench', 'sort_order' => 9, 'fr' => 'Matériel Défectueux', 'en' => 'Defective Equipment'],
            ['key' => 'other', 'icon' => 'CircleHelp', 'sort_order' => 10, 'fr' => 'Autre', 'en' => 'Other'],
        ];

        foreach ($riskTypes as $data) {
            $riskType = RiskType::updateOrCreate(
                ['key' => $data['key']],
                [
                    'icon' => $data['icon'],
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );

            foreach (['fr', 'en'] as $locale) {
                $riskType->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $data[$locale]]
                );
            }
        }
    }
}
