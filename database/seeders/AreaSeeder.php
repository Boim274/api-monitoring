<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\User;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return;
        }

        $areas = [
            ['area_name'=>'BE Area','area_code'=>'BE','area_location'=>'AICC'],
            ['area_name'=>'MM Area','area_code'=>'MM','area_location'=>'AICC'],
            ['area_name'=>'OC Area','area_code'=>'OC','area_location'=>'AICC'],
        ];


        foreach ($areas as $data) {
            Area::create([
                'area_name'     => $data['area_name'],
                'area_code'     => $data['area_code'],
                'area_location' => $data['area_location'],
                'status'        => 'active',
                'date_active'   => now()->toDateString(),
                'admin_id'      => $admin->id,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}
