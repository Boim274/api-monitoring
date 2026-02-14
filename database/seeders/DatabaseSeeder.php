<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\User;
use COM;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {
        $this->call([
        UserSeeder::class,
        CategorySeeder::class,
        AreaSeeder::class,
        DeviceSeeder::class,

        // SensorSeeder::class,

        // AlarmSeeder::class,
        // AlarmLogSeeder::class,

        // SensorLogSeeder::class,
        ]);
    }
}
