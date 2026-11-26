<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\VaccineTemplate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // SAMPLE schedule. Replace with your country's official schedule before real use.
        $schedule = [
            ['BCG, Hepatitis B (dose 1), OPV 0', 'vaccine', 0, 'Given at birth.'],
            ['First newborn checkup', 'checkup', 7, 'Weight, feeding, jaundice check.'],
            ['One-month checkup', 'checkup', 30, 'Growth and feeding review.'],
            ['2-month vaccines (Penta 1, OPV 1, PCV 1, Rota 1)', 'vaccine', 60, 'First routine round.'],
            ['4-month vaccines (Penta 2, OPV 2, PCV 2, Rota 2)', 'vaccine', 120, 'Second routine round.'],
            ['6-month vaccines (Penta 3, OPV 3, PCV 3)', 'vaccine', 180, 'Third routine round.'],
            ['9-month vaccine (Measles)', 'vaccine', 270, 'Measles protection.'],
            ['One-year checkup and MMR', 'vaccine', 365, 'Growth review and MMR dose.'],
            ['18-month booster', 'vaccine', 548, 'Booster doses.'],
        ];
        foreach ($schedule as [$name, $type, $days, $desc]) {
            VaccineTemplate::updateOrCreate(['name' => $name], ['type' => $type, 'age_days' => $days, 'description' => $desc]);
        }

        // PLACEHOLDER clinics around Benghazi. Replace with real ones you collect.
        if (Clinic::count() === 0) {
            Clinic::insert([
                ['name' => 'Sample Health Center 1 (replace me)', 'city' => 'Benghazi', 'address' => 'Add address', 'phone' => '', 'hours' => 'Sat-Thu 8:00-14:00', 'lat' => 32.1167, 'lng' => 20.0667, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Sample Health Center 2 (replace me)', 'city' => 'Benghazi', 'address' => 'Add address', 'phone' => '', 'hours' => 'Sat-Thu 8:00-14:00', 'lat' => 32.0900, 'lng' => 20.0900, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
