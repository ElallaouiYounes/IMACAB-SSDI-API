<?php

namespace Database\Seeders;

use App\Models\IncidentCategory;
use App\Models\IncidentItem;
use Illuminate\Database\Seeder;

class IncidentItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['category_key' => 'wiring', 'key' => 'stripped_cables', 'icon' => 'Cable', 'priority' => 'high', 'sort_order' => 1, 'fr_name' => 'Câbles dénudés', 'fr_description' => 'Exposés ou effilochés', 'en_name' => 'Stripped cables', 'en_description' => 'Exposed or frayed'],
            ['category_key' => 'wiring', 'key' => 'cables_on_floor', 'icon' => 'Cable', 'priority' => 'medium', 'sort_order' => 2, 'fr_name' => 'Câbles au sol', 'fr_description' => 'En travers du passage', 'en_name' => 'Cables on floor', 'en_description' => 'Across the walkway'],
            ['category_key' => 'wiring', 'key' => 'cable_overheating', 'icon' => 'Cable', 'priority' => 'critical', 'sort_order' => 3, 'fr_name' => 'Surchauffe de câbles', 'fr_description' => 'Chaud ou odeur suspecte', 'en_name' => 'Cable overheating', 'en_description' => 'Hot or suspicious smell'],

            ['category_key' => 'electrical_cabinets', 'key' => 'open_cabinet', 'icon' => 'PanelTopOpen', 'priority' => 'high', 'sort_order' => 1, 'fr_name' => 'Armoire ouverte', 'fr_description' => 'Porte non verrouillée', 'en_name' => 'Open cabinet', 'en_description' => 'Door not locked'],
            ['category_key' => 'electrical_cabinets', 'key' => 'burned_component', 'icon' => 'Cpu', 'priority' => 'high', 'sort_order' => 2, 'fr_name' => 'Composant brûlé', 'fr_description' => 'Brûlé ou carbonisé', 'en_name' => 'Burned component', 'en_description' => 'Burned or charred'],
            ['category_key' => 'electrical_cabinets', 'key' => 'missing_labeling', 'icon' => 'FileText', 'priority' => 'low', 'sort_order' => 3, 'fr_name' => 'Étiquetage manquant', 'fr_description' => 'Étiquettes absentes', 'en_name' => 'Missing labeling', 'en_description' => 'Missing labels'],

            ['category_key' => 'power_supply', 'key' => 'short_circuit', 'icon' => 'Zap', 'priority' => 'high', 'sort_order' => 1, 'fr_name' => 'Court-circuit (Flash)', 'fr_description' => 'Étincelles, bruit sec', 'en_name' => 'Short circuit (Flash)', 'en_description' => 'Sparks, sharp noise'],
            ['category_key' => 'power_supply', 'key' => 'defective_socket', 'icon' => 'PlugZap', 'priority' => 'medium', 'sort_order' => 2, 'fr_name' => 'Prise défectueuse', 'fr_description' => 'Loose, brisée, étincelante', 'en_name' => 'Defective socket', 'en_description' => 'Loose, broken, sparking'],
            ['category_key' => 'power_supply', 'key' => 'power_outage', 'icon' => 'BatteryWarning', 'priority' => 'medium', 'sort_order' => 3, 'fr_name' => 'Panne de secteur', 'fr_description' => 'Coupure dans une zone', 'en_name' => 'Power outage', 'en_description' => 'Outage in an area'],

            ['category_key' => 'other_electrical', 'key' => 'other_electrical_incident', 'icon' => 'CircleHelp', 'priority' => 'medium', 'sort_order' => 1, 'fr_name' => 'Autre', 'fr_description' => 'Description personnalisée', 'en_name' => 'Other', 'en_description' => 'Custom description'],
        ];

        foreach ($items as $data) {
            $category = IncidentCategory::where('key', $data['category_key'])->firstOrFail();

            $item = IncidentItem::updateOrCreate(
                ['key' => $data['key']],
                [
                    'incident_category_id' => $category->id,
                    'icon' => $data['icon'],
                    'priority' => $data['priority'],
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );

            $item->translations()->updateOrCreate(
                ['locale' => 'fr'],
                [
                    'name' => $data['fr_name'],
                    'description' => $data['fr_description'],
                ]
            );

            $item->translations()->updateOrCreate(
                ['locale' => 'en'],
                [
                    'name' => $data['en_name'],
                    'description' => $data['en_description'],
                ]
            );
        }
    }
}
