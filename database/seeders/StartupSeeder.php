<?php

namespace Database\Seeders;

use App\Models\Startup;
use App\Models\Sector;
use App\Models\State;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = Sector::all()->pluck('id', 'name');
        $states = State::all()->pluck('id', 'name');

        $allStateStartups = [
            "Andhra Pradesh" => [
                ["name" => "Pi Data Centers", "sector" => "IT Services"],
                ["name" => "Vera Healthcare", "sector" => "HealthTech"]
            ],
            "Arunachal Pradesh" => [
                ["name" => "Dawnlit Organics", "sector" => "AgriTech"],
                ["name" => "Albe.in", "sector" => "E-commerce"],
                ["name" => "Heirloom Basket", "sector" => "FoodTech"]
            ],
            "Assam" => [
                ["name" => "Brahmaputra Fables", "sector" => "E-commerce"],
                ["name" => "Automovill", "sector" => "Automotive"]
            ],
            "Bihar" => [
                ["name" => "DeHaat", "sector" => "AgriTech"],
                ["name" => "RailRestro", "sector" => "FoodTech"]
            ],
            "Chhattisgarh" => [
                ["name" => "Social9", "sector" => "SaaS"],
                ["name" => "Minemag", "sector" => "SaaS"]
            ],
            "Goa" => [
                ["name" => "Spintly", "sector" => "PropTech"],
                ["name" => "Tea Trunk", "sector" => "FoodTech"],
                ["name" => "Molbio Diagnostics", "sector" => "HealthTech"]
            ],
            "Gujarat" => [
                ["name" => "Lendingkart", "sector" => "FinTech"],
                ["name" => "Infibeam", "sector" => "E-commerce"],
                ["name" => "Beardo", "sector" => "E-commerce"],
                ["name" => "Hubilo", "sector" => "SaaS"]
            ],
            "Haryana" => [
                ["name" => "Zomato", "sector" => "FoodTech"],
                ["name" => "OYO", "sector" => "Hospitality"],
                ["name" => "Delhivery", "sector" => "LogiTech"],
                ["name" => "PolicyBazaar", "sector" => "InsurTech"],
                ["name" => "Lenskart", "sector" => "E-commerce"]
            ],
            "Himachal Pradesh" => [
                ["name" => "PixaHive", "sector" => "SaaS"],
                ["name" => "Agastya", "sector" => "EdTech"]
            ],
            "Jharkhand" => [
                ["name" => "Osam Dairy", "sector" => "AgriTech"],
                ["name" => "Ziffy", "sector" => "LogiTech"]
            ],
            "Karnataka" => [
                ["name" => "Flipkart", "sector" => "E-commerce"],
                ["name" => "Ola", "sector" => "LogiTech"],
                ["name" => "PhonePe", "sector" => "FinTech"],
                ["name" => "Swiggy", "sector" => "FoodTech"],
                ["name" => "Zerodha", "sector" => "FinTech"],
                ["name" => "Razorpay", "sector" => "FinTech"],
                ["name" => "BYJU'S", "sector" => "EdTech"]
            ],
            "Kerala" => [
                ["name" => "FreshToHome", "sector" => "E-commerce"],
                ["name" => "CareStack", "sector" => "HealthTech"]
            ],
            "Madhya Pradesh" => [
                ["name" => "ShopKirana", "sector" => "E-commerce"],
                ["name" => "Gramophone", "sector" => "AgriTech"]
            ],
            "Maharashtra" => [
                ["name" => "Nykaa", "sector" => "E-commerce"],
                ["name" => "BookMyShow", "sector" => "Media & Entertainment"],
                ["name" => "BillDesk", "sector" => "FinTech"],
                ["name" => "Dream11", "sector" => "Gaming"],
                ["name" => "PharmEasy", "sector" => "HealthTech"]
            ],
            "Manipur" => [
                ["name" => "Addble Solutions", "sector" => "E-commerce"],
                ["name" => "Green Biotech", "sector" => "AgriTech"]
            ],
            "Meghalaya" => [
                ["name" => "Ruralnomics", "sector" => "AgriTech"],
                ["name" => "The Tea Story", "sector" => "FoodTech"]
            ],
            "Mizoram" => [
                ["name" => "Tribeland Coffee", "sector" => "FoodTech"],
                ["name" => "Mizoram Food & Beverages", "sector" => "FoodTech"]
            ],
            "Nagaland" => [
                ["name" => "Sutsung Enterprise", "sector" => "AgriTech"],
                ["name" => "Nagaland Coffee", "sector" => "FoodTech"]
            ],
            "Odisha" => [
                ["name" => "Milk Mantra", "sector" => "AgriTech"],
                ["name" => "iServeU", "sector" => "FinTech"]
            ],
            "Punjab" => [
                ["name" => "AgNext", "sector" => "AgriTech"],
                ["name" => "Jugnoo", "sector" => "LogiTech"],
                ["name" => "Trident Group", "sector" => "Manufacturing"]
            ],
            "Rajasthan" => [
                ["name" => "CarDekho", "sector" => "Automotive"],
                ["name" => "DealShare", "sector" => "E-commerce"]
            ],
            "Sikkim" => [
                ["name" => "O’Clock Sikkim", "sector" => "E-commerce"],
                ["name" => "Mitho Sikkim", "sector" => "FoodTech"]
            ],
            "Tamil Nadu" => [
                ["name" => "Zoho", "sector" => "SaaS"],
                ["name" => "Freshworks", "sector" => "SaaS"]
            ],
            "Telangana" => [
                ["name" => "Darwinbox", "sector" => "SaaS"],
                ["name" => "Skyroot Aerospace", "sector" => "SpaceTech"]
            ],
            "Tripura" => [
                ["name" => "I-Log", "sector" => "LogiTech"],
                ["name" => "T-KART", "sector" => "E-commerce"]
            ],
            "Uttar Pradesh" => [
                ["name" => "Paytm", "sector" => "FinTech"],
                ["name" => "Pine Labs", "sector" => "FinTech"],
                ["name" => "PhysicsWallah", "sector" => "EdTech"]
            ],
            "Uttarakhand" => [
                ["name" => "IndyLogix", "sector" => "IT Services"],
                ["name" => "Agron", "sector" => "BioTech"]
            ],
            "West Bengal" => [
                ["name" => "Wow! Momo", "sector" => "FoodTech"],
                ["name" => "Teabox", "sector" => "E-commerce"]
            ],
            "Andaman & Nicobar Islands" => [
                ["name" => "G.K. Sauces", "sector" => "FoodTech"],
                ["name" => "Island Explorers", "sector" => "Travel & Tourism"]
            ],
            "Chandigarh" => [
                ["name" => "Jugnoo", "sector" => "LogiTech"],
                ["name" => "Pumpkart", "sector" => "E-commerce"]
            ],
            "Dadra & Nagar Haveli" => [
                ["name" => "BYITC", "sector" => "EdTech"],
                ["name" => "LMK Hospitalities", "sector" => "Travel & Tourism"]
            ],
            "Delhi" => [
                ["name" => "Lenskart", "sector" => "E-commerce"],
                ["name" => "Snapdeal", "sector" => "E-commerce"],
                ["name" => "Cars24", "sector" => "Automotive"],
                ["name" => "BharatPe", "sector" => "FinTech"]
            ],
            "Jammu & Kashmir" => [
                ["name" => "FastBeetle", "sector" => "LogiTech"],
                ["name" => "Kashmir Box", "sector" => "E-commerce"]
            ],
            "Ladakh" => [
                ["name" => "Siachen Naturals", "sector" => "AgriTech"],
                ["name" => "Pagir", "sector" => "Manufacturing"]
            ],
            "Lakshadweep" => [
                ["name" => "Tuna House", "sector" => "FoodTech"],
                ["name" => "Sea Shells", "sector" => "Manufacturing"]
            ],
            "Puducherry" => [
                ["name" => "Atandra Energy", "sector" => "IoT"],
                ["name" => "Vayavya Labs", "sector" => "SaaS"]
            ]
        ];

        foreach ($allStateStartups as $stateName => $startupsInState) {
            $stateId = $states[$stateName] ?? null;
            if (!$stateId) continue;

            foreach ($startupsInState as $data) {
                Startup::create([
                    'name' => $data['name'],
                    'sector_id' => $sectors[$data['sector']] ?? $sectors['SaaS'],
                    'state_id' => $stateId,
                    'funding_amount' => rand(5000000, 5000000000), // Random realistic funding for these
                    'founded_year' => rand(2010, 2024),
                    'status' => 'active',
                ]);
            }
        }
    }
}
