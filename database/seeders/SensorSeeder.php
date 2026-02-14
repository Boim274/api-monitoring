<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Sensor;
use Illuminate\Database\Seeder;

class SensorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $devices = Device::all()->keyBy('serial_number');
        $sensors = [


            // Area A (Device 1)
            [
                'device_id' => 1,
                'sensor_name' => 'Vibration Sensor A1',
                'category' => 'Vibration',
                'unit' => 'mm/s',
                'mqtt_topic' => 'device/1/vibration',
                'is_active' => true,
            ],
            [
                'device_id' => 1,
                'sensor_name' => 'Pressure Sensor A1',
                'category' => 'Pressure',
                'unit' => 'bar',
                'mqtt_topic' => 'device/1/pressure',
                'is_active' => true,
            ],
            [
                'device_id' => 1,
                'sensor_name' => 'Temperature Sensor A1',
                'category' => 'Temperature',
                'unit' => '°C',
                'mqtt_topic' => 'device/1/temperature',
                'is_active' => true,
            ],

            // Area B (Device 2)
            [
                'device_id' => 2,
                'sensor_name' => 'Vibration Sensor B1',
                'category' => 'Vibration',
                'unit' => 'mm/s',
                'mqtt_topic' => 'device/2/vibration',
                'is_active' => true,
            ],
            [
                'device_id' => 2,
                'sensor_name' => 'Pressure Sensor B1',
                'category' => 'Pressure',
                'unit' => 'bar',
                'mqtt_topic' => 'device/2/pressure',
                'is_active' => true,
            ],
            [
                'device_id' => 2,
                'sensor_name' => 'Temperature Sensor B1',
                'category' => 'Temperature',
                'unit' => '°C',
                'mqtt_topic' => 'device/2/temperature',
                'is_active' => true,
            ],

            // Area C (Device 3)
            [
                'device_id' => 3,
                'sensor_name' => 'Vibration Sensor C1',
                'category' => 'Vibration',
                'unit' => 'mm/s',
                'mqtt_topic' => 'device/3/vibration',
                'is_active' => true,
            ],
            [
                'device_id' => 3,
                'sensor_name' => 'Pressure Sensor C1',
                'category' => 'Pressure',
                'unit' => 'bar',
                'mqtt_topic' => 'device/3/pressure',
                'is_active' => true,
            ],
            [
                'device_id' => 3,
                'sensor_name' => 'Temperature Sensor C1',
                'category' => 'Temperature',
                'unit' => '°C',
                'mqtt_topic' => 'device/3/temperature',
                'is_active' => true,
            ],
        ];

        foreach ($sensors as $s) {

            $device = $devices[$s['device_sn']] ?? null;
            if (!$device) continue;

            Sensor::updateOrCreate(
                [
                    'mqtt_topic' => "device/{$device->id}/{$s['category']}", // unik
                ],
                [
                    'device_id'   => $device->id,
                    'sensor_name' => $s['name'],
                    'category'    => $s['category'],
                    'unit'        => $s['unit'],
                    'is_active'   => true,
                ]
            );
        }
    }
}
