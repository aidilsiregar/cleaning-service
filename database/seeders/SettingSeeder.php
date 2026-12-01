<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {

        Setting::create([

            'company_name'=>'Cleaning Service',

            'phone'=>'081234567890',

            'email'=>'info@cleaning.com',

            'address'=>'Medan, Indonesia',

            'about'=>'Professional Cleaning Service'

        ]);

    }
}