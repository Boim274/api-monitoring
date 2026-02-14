<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\Area;
use App\Models\Category;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        // misal area sudah ada: BE, MM, OC
        $areas = Area::pluck('id', 'area_code')->toArray(); // ['BE' => 1, 'MM' => 2, 'OC' => 3]

        $devices = [
            ['device_name' => 'BE1', 'area_code' => 'BE', 'category_name' => 'vibration'],
            ['device_name' => 'BE2', 'area_code' => 'BE', 'category_name' => 'vibration'],
            ['device_name' => 'MM1', 'area_code' => 'MM', 'category_name' => 'temperature'],
            ['device_name' => 'MM2', 'area_code' => 'MM', 'category_name' => 'humidity'],
            ['device_name' => 'MM3', 'area_code' => 'MM', 'category_name' => 'pressure'],
            ['device_name' => 'MM4', 'area_code' => 'MM', 'category_name' => 'vibration'],
            ['device_name' => 'OC1', 'area_code' => 'OC', 'category_name' => 'temperature'],
            ['device_name' => 'OC2', 'area_code' => 'OC', 'category_name' => 'humidity'],
            ['device_name' => 'OC3', 'area_code' => 'OC', 'category_name' => 'pressure'],
            ['device_name' => 'OC4', 'area_code' => 'OC', 'category_name' => 'vibration'],
        ];

        foreach ($devices as $dev) {
            $device = Device::firstOrCreate(
                ['device_name' => $dev['device_name']],
                [
                    'area_id' => $areas[$dev['area_code']] ?? null,
                    'category_id' => Category::where('category_name', $dev['category_name'])->first()->id ?? 1,
                    'serial_number' => strtoupper($dev['device_name']).'_SN',
                    'mqtt_topic' => 'device/' . strtolower($dev['device_name']),
                    'device_description' => $dev['device_name'] . ' sensor device',
                    'status' => 'offline',
                    'is_active' => true,
                ]
            );

            // buat sensor default per device (sesuai category)
            $unit = match(strtolower($dev['category_name'])) {
                'vibration' => 'mm/s',
                'pressure' => 'bar',
                'temperature' => '°C',
                'humidity' => '%',
                default => null
            };

            $device->sensors()->firstOrCreate(
                ['category' => strtolower($dev['category_name'])],
                [
                    'sensor_name' => $device->device_name . ' ' . ucfirst($dev['category_name']),
                    'unit' => $unit,
                    'mqtt_topic' => $device->mqtt_topic,
                    'status' => 'offline',
                    'is_active' => true,
                ]
            );
        }
    }
}
