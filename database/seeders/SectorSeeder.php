<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            'FinTech', 'EdTech', 'HealthTech', 'AgriTech',
            'E-commerce', 'SaaS', 'AI / ML', 'IoT',
            'CleanTech', 'FoodTech', 'LogiTech', 'InsurTech',
            'PropTech', 'Gaming', 'Media & Entertainment',
            'Cybersecurity', 'BioTech', 'SpaceTech', 'Manufacturing', 'Hospitality',
            'IT Services', 'Automotive', 'Travel & Tourism',
        ];

        foreach ($sectors as $sector) {
            Sector::create(['name' => $sector]);
        }
    }
}
