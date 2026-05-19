<?php

namespace Database\Seeders;

use App\Models\Crop;
use App\Models\Advisory;
use App\Models\Alert;
use App\Models\FarmerProfile;
use App\Models\PestAlert;
use App\Models\PestReport;
use App\Models\User;
use App\Models\WeatherAdvisory;
use App\Models\WeatherLog;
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
        $officer = User::factory()->create([
            'name' => 'Agri Officer',
            'email' => 'officer@krishimitra.test',
        ]);

        Crop::insert([
            ['name' => 'Rice', 'season' => 'Kharif', 'soil_type' => 'Clay', 'min_rainfall' => 900, 'max_rainfall' => 1600, 'min_temperature' => 22, 'max_temperature' => 35, 'water_need' => 'High', 'sustainability_tip' => 'Use alternate wetting and drying to reduce water use.', 'precautions' => 'Avoid sowing before stable monsoon; maintain field drainage after heavy rain.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wheat', 'season' => 'Rabi', 'soil_type' => 'Loamy', 'min_rainfall' => 350, 'max_rainfall' => 750, 'min_temperature' => 12, 'max_temperature' => 25, 'water_need' => 'Medium', 'sustainability_tip' => 'Use zero tillage and residue retention for soil moisture.', 'precautions' => 'Protect crop from terminal heat during grain filling.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maize', 'season' => 'Kharif', 'soil_type' => 'Loamy', 'min_rainfall' => 500, 'max_rainfall' => 900, 'min_temperature' => 18, 'max_temperature' => 32, 'water_need' => 'Medium', 'sustainability_tip' => 'Intercrop with pulses to improve nitrogen balance.', 'precautions' => 'Watch for fall armyworm after humid spells.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chickpea', 'season' => 'Rabi', 'soil_type' => 'Black', 'min_rainfall' => 300, 'max_rainfall' => 650, 'min_temperature' => 15, 'max_temperature' => 30, 'water_need' => 'Low', 'sustainability_tip' => 'Use seed treatment and avoid excess irrigation.', 'precautions' => 'Do not sow in waterlogged fields; monitor pod borer.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cotton', 'season' => 'Kharif', 'soil_type' => 'Black', 'min_rainfall' => 600, 'max_rainfall' => 1100, 'min_temperature' => 21, 'max_temperature' => 36, 'water_need' => 'Medium', 'sustainability_tip' => 'Adopt drip irrigation and pheromone traps.', 'precautions' => 'Check for sucking pests after dry, warm weather.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        FarmerProfile::insert([
            ['farmer_name' => 'Ramesh Patil', 'village' => 'Sangola', 'district' => 'Solapur', 'state' => 'Maharashtra', 'phone' => '9876543210', 'land_area' => 3.5, 'soil_type' => 'Black', 'irrigation_source' => 'Drip', 'preferred_season' => 'Kharif', 'created_at' => now(), 'updated_at' => now()],
            ['farmer_name' => 'Meena Sharma', 'village' => 'Bassi', 'district' => 'Jaipur', 'state' => 'Rajasthan', 'phone' => '9123456780', 'land_area' => 2.0, 'soil_type' => 'Loamy', 'irrigation_source' => 'Canal', 'preferred_season' => 'Rabi', 'created_at' => now(), 'updated_at' => now()],
        ]);

        WeatherAdvisory::insert([
            ['district' => 'Solapur', 'forecast_date' => now()->addDay()->toDateString(), 'rainfall_mm' => 18, 'temperature_c' => 32, 'humidity' => 62, 'wind_speed' => 14, 'warning_level' => 'Moderate', 'message' => 'Light rainfall likely. Complete fertilizer application before evening and avoid pesticide spray during wind.', 'created_at' => now(), 'updated_at' => now()],
            ['district' => 'Jaipur', 'forecast_date' => now()->addDays(2)->toDateString(), 'rainfall_mm' => 4, 'temperature_c' => 38, 'humidity' => 35, 'wind_speed' => 18, 'warning_level' => 'High', 'message' => 'Heat stress risk. Irrigate early morning and use mulching for young crops.', 'created_at' => now(), 'updated_at' => now()],
            ['district' => 'Nagpur', 'forecast_date' => now()->addDays(3)->toDateString(), 'rainfall_mm' => 72, 'temperature_c' => 29, 'humidity' => 84, 'wind_speed' => 21, 'warning_level' => 'Severe', 'message' => 'Heavy rainfall warning. Keep drainage channels open and postpone sowing on low-lying plots.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        PestAlert::insert([
            ['crop_name' => 'Rice', 'pest_name' => 'Stem Borer', 'risk_level' => 'Moderate', 'symptoms' => 'Dead hearts in vegetative stage and white ear heads after panicle initiation.', 'prevention' => 'Use light traps, remove stubbles, and maintain balanced nitrogen.', 'organic_treatment' => 'Apply neem seed kernel extract and release Trichogramma cards.', 'created_at' => now(), 'updated_at' => now()],
            ['crop_name' => 'Maize', 'pest_name' => 'Fall Armyworm', 'risk_level' => 'High', 'symptoms' => 'Window-pane leaf damage, whorl feeding, and fresh frass near growing point.', 'prevention' => 'Inspect fields twice a week during humid weather and destroy egg masses.', 'organic_treatment' => 'Use neem oil spray and sand-lime application in whorls.', 'created_at' => now(), 'updated_at' => now()],
            ['crop_name' => 'Cotton', 'pest_name' => 'Whitefly', 'risk_level' => 'High', 'symptoms' => 'Leaf curling, honeydew, sooty mould, and weak plant growth.', 'prevention' => 'Avoid excess nitrogen and install yellow sticky traps.', 'organic_treatment' => 'Spray neem oil or soap solution during early infestation.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Advisory::insert([
            ['user_id' => $officer->id, 'crop_id' => 1, 'title' => 'Rice field drainage advisory', 'category' => 'Weather', 'priority' => 'High', 'message' => 'Rainfall is expected in paddy zones. Maintain drainage and avoid excess nitrogen.', 'action_steps' => 'Clean field channels, inspect bunds, and delay spray operations during rain.', 'valid_until' => now()->addWeek()->toDateString(), 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $officer->id, 'crop_id' => 3, 'title' => 'Maize pest scouting advisory', 'category' => 'Pest', 'priority' => 'Moderate', 'message' => 'Humid weather can increase fall armyworm risk in maize.', 'action_steps' => 'Inspect whorls twice weekly and use neem treatment at early symptoms.', 'valid_until' => now()->addDays(10)->toDateString(), 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Alert::insert([
            ['user_id' => $officer->id, 'title' => 'Heavy rainfall watch', 'type' => 'Weather', 'severity' => 'High', 'message' => 'Nagpur district has a heavy rainfall warning for the next forecast cycle.', 'is_read' => false, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $officer->id, 'title' => 'Cotton whitefly risk', 'type' => 'Pest', 'severity' => 'Moderate', 'message' => 'Install yellow sticky traps and avoid excess nitrogen.', 'is_read' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        PestReport::create([
            'crop_id' => 3,
            'farmer_name' => 'Suresh Jadhav',
            'district' => 'Nagpur',
            'pest_name' => 'Fall Armyworm',
            'symptoms' => 'Leaf windowing and frass found inside maize whorls.',
            'severity' => 'High',
            'recommendation' => 'Destroy egg masses, apply neem oil, and monitor the field after three days.',
        ]);

        WeatherLog::insert([
            ['district' => 'Solapur', 'logged_at' => now(), 'rainfall_mm' => 18, 'temperature_c' => 32, 'humidity' => 62, 'wind_speed' => 14, 'condition' => 'Moderate', 'source' => 'Seeder', 'created_at' => now(), 'updated_at' => now()],
            ['district' => 'Nagpur', 'logged_at' => now(), 'rainfall_mm' => 72, 'temperature_c' => 29, 'humidity' => 84, 'wind_speed' => 21, 'condition' => 'Severe', 'source' => 'Seeder', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
