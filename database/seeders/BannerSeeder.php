<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {

        Banner::create([

            'title'=>'Cleaning Service Terbaik',

            'subtitle'=>'Rumah Bersih Hidup Nyaman',

            'image'=>'banner.jpg',

            'button_text'=>'Pesan Sekarang',

            'button_link'=>'/booking'

        ]);

    }
}