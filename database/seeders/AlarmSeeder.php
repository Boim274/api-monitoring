<?php

namespace Database\Seeders;

use App\Models\Alarm;
use App\Models\Sensor;
use Illuminate\Database\Seeder;

class AlarmSeeder extends Seeder
{
    public function run(): void
    {
        $sensors = Sensor::all();

        foreach ($sensors as $sensor) {

            [$low, $high] = match ($sensor->category) {
                'temperature' => [20, 40],
                'pressure'    => [1, 5],
                'vibration'   => [2, 10],
                'current'     => [5, 20],
                default       => [0, 100],
            };

            Alarm::updateOrCreate(
                ['sensor_id' => $sensor->id], // biar gak duplicate
                [
                    'low_value'  => $low,
                    'high_value' => $high,
                    'low_text'   => 'Below normal',
                    'high_text'  => 'Above limit',
                    'is_active'  => true,
                ]
            );
        }
    }
}
