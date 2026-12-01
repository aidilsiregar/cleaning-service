<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {

        $services=[

            ['Home Cleaning',150000],

            ['Office Cleaning',350000],

            ['Sofa Cleaning',100000],

            ['Carpet Cleaning',120000],

            ['Kitchen Cleaning',175000],

            ['Bathroom Cleaning',95000],

            ['Window Cleaning',90000],

            ['Deep Cleaning',500000],

            ['Move In Cleaning',400000],

            ['Move Out Cleaning',450000]

        ];

        foreach($services as $service){

            Service::create([

                'name'=>$service[0],

                'slug'=>Str::slug($service[0]),

                'category'=>'Cleaning',

                'price'=>$service[1],

                'discount_price'=>null,

                'duration'=>120,

                'unit'=>'Per Visit',

                'description'=>'Professional Cleaning Service',

                'featured'=>true,

                'status'=>true

            ]);

        }

    }
}