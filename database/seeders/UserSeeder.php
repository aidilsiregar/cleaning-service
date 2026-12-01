<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        User::create([

            'name'=>'Administrator',

            'email'=>'admin@cleaning.com',

            'phone'=>'081111111111',

            'role'=>'admin',

            'status'=>true,

            'password'=>Hash::make('password')

        ]);

        User::create([

            'name'=>'Petugas Cleaning',

            'email'=>'staff@cleaning.com',

            'phone'=>'082222222222',

            'role'=>'staff',

            'status'=>true,

            'password'=>Hash::make('password')

        ]);

        User::create([

            'name'=>'Customer',

            'email'=>'customer@cleaning.com',

            'phone'=>'083333333333',

            'role'=>'customer',

            'status'=>true,

            'password'=>Hash::make('password')

        ]);

    }
}