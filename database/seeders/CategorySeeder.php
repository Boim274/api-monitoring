<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                'category_name' => 'Vibration',
                'description' => 'Sensor getaran'
            ],
            [
                'category_name' => 'Temperature',
                'description' => 'Sensor temperatur'
            ],
            [
                'category_name' => 'Pressure',
                'description' => 'Sensor Tekanan'
            ],
        ]);
    }
}
