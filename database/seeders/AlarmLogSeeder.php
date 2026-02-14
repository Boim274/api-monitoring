<?php

namespace Database\Seeders;

use App\Models\Alarm;
use App\Models\AlarmLog;
use Illuminate\Database\Seeder;

class AlarmLogSeeder extends Seeder
{
    public function run(): void
    {
        $alarms = Alarm::with('sensor')->get();

        foreach ($alarms as $alarm) {

            $created = 0;

            for ($i = 0; $i < 50; $i++) {

                // range lebih natural di sekitar threshold
                $min = ($alarm->low_value ?? 0) - 20;
                $max = ($alarm->high_value ?? 100) + 20;

                $value = rand($min, $max);

                $status = null;

                if ($alarm->low_value !== null && $value < $alarm->low_value) {
                    $status = 'low';
                } elseif ($alarm->high_value !== null && $value > $alarm->high_value) {
                    $status = 'high';
                }

                // cuma simpan kalau trigger
                if ($status) {
                    AlarmLog::create([
                        'alarm_id' => $alarm->id,
                        'value' => $value,
                        'status' => $status,
                        'message' => $status === 'low'
                            ? ($alarm->low_text ?? 'Below limit')
                            : ($alarm->high_text ?? 'Above limit'),
                        'triggered_at' => now()->subMinutes(rand(1, 1000)),
                    ]);

                    $created++;
                }
            }

            // jaga-jaga kalau random kebetulan nggak trigger sama sekali
            if ($created === 0) {
                AlarmLog::create([
                    'alarm_id' => $alarm->id,
                    'value' => ($alarm->high_value ?? 50) + 10,
                    'status' => 'high',
                    'message' => $alarm->high_text ?? 'Forced high alarm',
                    'triggered_at' => now(),
                ]);
            }
        }
    }
}
