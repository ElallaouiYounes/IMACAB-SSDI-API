<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            ['key' => 'workshop', 'icon' => 'Settings', 'sort_order' => 1, 'fr' => 'Atelier', 'en' => 'Workshop'],
            ['key' => 'warehouse', 'icon' => 'Warehouse', 'sort_order' => 2, 'fr' => 'Entrepôt', 'en' => 'Warehouse'],
            ['key' => 'administration', 'icon' => 'Building2', 'sort_order' => 3, 'fr' => 'Administration', 'en' => 'Administration'],
            ['key' => 'infirmary', 'icon' => 'Hospital', 'sort_order' => 4, 'fr' => 'Infirmerie', 'en' => 'Infirmary'],
            ['key' => 'parking', 'icon' => 'SquareParking', 'sort_order' => 5, 'fr' => 'Parking', 'en' => 'Parking'],
            ['key' => 'servers_it', 'icon' => 'Server', 'sort_order' => 6, 'fr' => 'Serveurs / IT', 'en' => 'Servers / IT'],
            ['key' => 'outdoor_area', 'icon' => 'MapPin', 'sort_order' => 7, 'fr' => 'Zone extérieure', 'en' => 'Outdoor Area'],
            ['key' => 'other_location', 'icon' => 'CircleHelp', 'sort_order' => 8, 'fr' => 'Autre localisation', 'en' => 'Other Location'],
        ];

        foreach ($zones as $data) {
            $zone = Zone::updateOrCreate(
                ['key' => $data['key']],
                [
                    'icon' => $data['icon'],
                    'is_active' => true,
                    'sort_order' => $data['sort_order'],
                ]
            );

            foreach (['fr', 'en'] as $locale) {
                $zone->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $data[$locale],
                        'description' => null,
                    ]
                );
            }
        }
    }
}
