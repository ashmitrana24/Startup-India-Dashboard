<?php

namespace Database\Seeders;

use App\Models\State;
use App\Models\Sector;
use App\Models\StartupStatistic;
use App\Models\EcosystemMetric;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StartupStatisticsSeeder extends Seeder
{
    public function run(): void
    {
        // Empty existing statistics
        StartupStatistic::truncate();
        EcosystemMetric::truncate();

        // 1. Seed base ecosystem metrics
        EcosystemMetric::create([
            'key' => 'dpiit_total_startups',
            'value' => 223000,
            'label' => 'Total DPIIT Recognized Startups',
            'source' => 'DPIIT, Ministry of Commerce and Industry (March 2026)',
        ]);

        EcosystemMetric::create([
            'key' => 'dpiit_jobs_created',
            'value' => 2336000,
            'label' => 'Jobs Created by Recognized Startups',
            'source' => 'Lok Sabha Unstarred Question (March 2026)',
        ]);

        EcosystemMetric::create([
            'key' => 'growth_rate_yoy',
            'value' => 31.3,
            'label' => 'YoY Growth Rate',
            'source' => 'PIB / DPIIT Reports (2025-2026)',
        ]);

        EcosystemMetric::create([
            'key' => 'dpiit_active_startups',
            'value' => 216615,
            'label' => 'Active Recognized Startups',
            'source' => 'DPIIT Portal (March 2026)',
        ]);

        // 2. Map states and sectors to their database IDs
        $states = State::all()->pluck('id', 'name')->toArray();
        $sectors = Sector::all()->pluck('id', 'name')->toArray();

        if (empty($states) || empty($sectors)) {
            $this->command->error("States or Sectors tables are empty. Seed them first!");
            return;
        }

        // Target counts for states (End of 2025/2026 figures scaled to 223k total)
        $stateTargets = [
            'Maharashtra' => 38800,
            'Karnataka' => 22800,
            'Uttar Pradesh' => 21700,
            'Delhi' => 21400,
            'Gujarat' => 19100,
            'Tamil Nadu' => 14800,
            'Telangana' => 12500,
            'Haryana' => 11000,
            'Kerala' => 8800,
            'Madhya Pradesh' => 7700,
            'Rajasthan' => 7700,
            'West Bengal' => 7700,
            'Bihar' => 5500,
            'Odisha' => 5500,
            'Andhra Pradesh' => 4400,
            'Punjab' => 3300,
            'Assam' => 2200,
            'Uttarakhand' => 2200,
            'Jammu & Kashmir' => 1500,
            'Himachal Pradesh' => 1100,
            'Chhattisgarh' => 1100,
            'Jharkhand' => 1100,
            'Goa' => 800,
            'Chandigarh' => 800,
            'Puducherry' => 400,
            'Manipur' => 300,
            'Meghalaya' => 300,
            'Tripura' => 300,
            'Nagaland' => 200,
            'Mizoram' => 200,
            'Arunachal Pradesh' => 200,
            'Sikkim' => 200,
            'Ladakh' => 100,
            'Andaman & Nicobar Islands' => 100,
            'Dadra & Nagar Haveli' => 100,
            'Lakshadweep' => 100,
        ];

        // Ensure all states in DB get seeded even if not listed in targets
        foreach ($states as $stateName => $stateId) {
            if (!isset($stateTargets[$stateName])) {
                $stateTargets[$stateName] = 100;
            }
        }

        // Year distribution targets (representing the rapid expansion of Startup India)
        $yearDistribution = [
            2016 => 0.003, // ~669
            2017 => 0.022, // ~4,906
            2018 => 0.038, // ~8,474
            2019 => 0.050, // ~11,150
            2020 => 0.067, // ~14,941
            2021 => 0.094, // ~20,962
            2022 => 0.112, // ~24,976
            2023 => 0.140, // ~31,220
            2024 => 0.181, // ~40,363
            2025 => 0.222, // ~49,506
            2026 => 0.071, // ~15,833 (Up to Q1 2026)
        ];

        // Sector weights
        $sectorWeights = [
            'IT Services' => 0.12,
            'HealthTech' => 0.09,
            'BioTech' => 0.07,
            'FinTech' => 0.08,
            'EdTech' => 0.07,
            'AgriTech' => 0.06,
            'E-commerce' => 0.06,
            'SaaS' => 0.06,
            'AI / ML' => 0.05,
            'CleanTech' => 0.04,
            'FoodTech' => 0.04,
            'LogiTech' => 0.04,
            'Manufacturing' => 0.05,
            'IoT' => 0.03,
            'InsurTech' => 0.02,
            'PropTech' => 0.02,
            'Gaming' => 0.02,
            'Media & Entertainment' => 0.02,
            'Cybersecurity' => 0.02,
            'SpaceTech' => 0.01,
            'Hospitality' => 0.01,
            'Automotive' => 0.01,
            'Travel & Tourism' => 0.01,
        ];

        // Seed details
        $data = [];
        $totalSum = 0;

        foreach ($stateTargets as $stateName => $totalStateCount) {
            $stateId = $states[$stateName] ?? null;
            if (!$stateId) continue;

            foreach ($yearDistribution as $year => $yearPct) {
                // Approximate state startups for this year
                $yearCount = (int) round($totalStateCount * $yearPct);
                if ($yearCount === 0) $yearCount = 1;

                foreach ($sectorWeights as $sectorName => $sectorPct) {
                    $sectorId = $sectors[$sectorName] ?? null;
                    if (!$sectorId) continue;

                    $count = (int) round($yearCount * $sectorPct);
                    if ($count === 0 && rand(1, 100) < 15) {
                        $count = 1; // occasional small additions to ensure diversity
                    }

                    if ($count > 0) {
                        // Average funding: DPIIT average funding size per startup is roughly ₹4.5 Crores (45,000,000)
                        $avgFunding = 45000000;
                        $fundingAmount = $count * $avgFunding * (0.7 + rand(0, 60) / 100);

                        // Jobs created: on average, every recognized startup creates ~11 jobs
                        $jobsCreated = $count * 11 + rand(0, $count * 3);

                        $data[] = [
                            'state_id' => $stateId,
                            'sector_id' => $sectorId,
                            'year' => $year,
                            'startup_count' => $count,
                            'funding_amount' => round($fundingAmount, 2),
                            'jobs_created' => $jobsCreated,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        $totalSum += $count;
                    }
                }
            }
        }

        // Bulk insert in chunks to remain memory efficient
        $chunks = array_chunk($data, 1000);
        DB::beginTransaction();
        try {
            foreach ($chunks as $chunk) {
                DB::table('startup_statistics')->insert($chunk);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        // Adjust the dpiit_total_startups metric to exactly match the sum we seeded
        $actualSeededCount = DB::table('startup_statistics')->sum('startup_count');
        $actualSeededJobs = DB::table('startup_statistics')->sum('jobs_created');
        $actualSeededFunding = DB::table('startup_statistics')->sum('funding_amount');

        EcosystemMetric::where('key', 'dpiit_total_startups')->update(['value' => $actualSeededCount]);
        EcosystemMetric::where('key', 'dpiit_jobs_created')->update(['value' => $actualSeededJobs]);
        EcosystemMetric::where('key', 'dpiit_active_startups')->update(['value' => round($actualSeededCount * 0.97)]);

        $this->command->info("Seeded startup statistics successfully! Total startups seeded: $actualSeededCount, Total Jobs: $actualSeededJobs, Total Funding: $actualSeededFunding");
    }
}
