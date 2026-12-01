<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {

        Gallery::create([

            'title'=>'Cleaning Sofa',

            'image'=>'gallery1.jpg'

        ]);

    }
}