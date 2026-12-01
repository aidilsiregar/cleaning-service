<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return;
        }

        Blog::create([
            'title'   => 'Tips Menjaga Kebersihan Rumah',
            'slug'    => Str::slug('Tips Menjaga Kebersihan Rumah'),
            'image'   => null,
            'content' => 'Artikel contoh untuk website Cleaning Service.',
            'user_id' => $admin->id,
            'status'  => true,
        ]);

        Blog::create([
            'title'   => '5 Alasan Menggunakan Jasa Cleaning Service',
            'slug'    => Str::slug('5 Alasan Menggunakan Jasa Cleaning Service'),
            'image'   => null,
            'content' => 'Artikel kedua sebagai contoh.',
            'user_id' => $admin->id,
            'status'  => true,
        ]);
    }
}