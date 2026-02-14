<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'no_phone' => '08123456789',
            'role' => 'admin',
            'status' => 'active',
            'password' => 'password'
        ]);
        User::create([
            'name' => 'superAdmin',
            'username' => 'superAdmin',
            'email' => 'superAdmin@gmail.com',
            'no_phone' => '08123456789',
            'role' => 'superAdmin',
            'status' => 'active',
            'password' => 'password'
        ]);
    }
}
