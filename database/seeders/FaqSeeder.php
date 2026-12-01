<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {

        Faq::create([

            'question'=>'Bagaimana cara booking?',

            'answer'=>'Silahkan login kemudian pilih menu booking.'

        ]);

    }
}