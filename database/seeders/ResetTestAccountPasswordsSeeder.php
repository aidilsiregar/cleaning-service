<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ResetTestAccountPasswordsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'admin@cleaning.com',
                'password' => 'Admin12345',
            ],
            [
                'email' => 'staff@cleaning.com',
                'password' => 'Staff12345',
            ],
            [
                'email' => 'customer@cleaning.com',
                'password' => 'Customer12345',
            ],
        ];

        DB::transaction(function () use ($accounts) {
            foreach ($accounts as $account) {
                $updated = DB::table('users')
                    ->where('email', $account['email'])
                    ->update([
                        'password' => Hash::make($account['password']),
                    ]);

                if ($updated === 0) {
                    throw new RuntimeException(
                        'Akun tidak ditemukan: ' . $account['email']
                    );
                }
            }
        });

        $this->command->info(
            'Password ketiga akun berhasil diperbarui.'
        );
    }
}
