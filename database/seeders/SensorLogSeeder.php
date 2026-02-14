<?php

namespace Database\Seeders;

use App\Models\Sensor;
use App\Models\SensorLog;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SensorLogSeeder extends Seeder
{
    public function run(): void
    {
        $sensors = Sensor::all();

        foreach ($sensors as $sensor) {
            for ($i = 0; $i < 100; $i++) {
                SensorLog::create([
                    'sensor_id' => $sensor->id,
                    'type' => fake()->randomElement(['info','warning','alarm']),
                    'message' => fake()->sentence(),
                    'value' => $this->fakeValue($sensor->category),
                    'created_at' => now()->subMinutes(100 - $i),
                    'updated_at' => now()->subMinutes(100 - $i),
                ]);
            }
        }
    }

    private function fakeValue($category)
    {
        return match(strtolower($category)) {
            'temperature' => rand(25, 40),
            'pressure' => rand(1, 5),
            'vibration' => rand(1, 10),
            default => rand(1, 10),
        };
    }

}
