<?php

namespace Database\Seeders;

use App\Models\Funding;
use App\Models\Startup;
use Illuminate\Database\Seeder;

class FundingSeeder extends Seeder
{
    public function run(): void
    {
        $startups = Startup::all();

        foreach ($startups as $startup) {
            // Each startup gets 1-5 funding rounds
            $rounds = fake()->numberBetween(1, 5);
            $startYear = $startup->founded_year;

            for ($i = 0; $i < $rounds; $i++) {
                $year = min($startYear + $i, 2026);
                $month = fake()->numberBetween(1, 12);
                $day = fake()->numberBetween(1, 28);

                Funding::create([
                    'startup_id' => $startup->id,
                    'amount' => fake()->numberBetween(100000, 100000000), // ₹1L - ₹10Cr
                    'date' => sprintf('%04d-%02d-%02d', $year, $month, $day),
                ]);
            }
        }
    }
}
