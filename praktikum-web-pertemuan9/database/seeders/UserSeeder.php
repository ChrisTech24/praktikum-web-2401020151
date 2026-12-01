<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Buat akun uji lokal untuk dua peran. Kata sandi hanya untuk latihan lokal.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin Uji',
                'password' => Hash::make('LatihanWeb123!'),
            ],
        );
        $admin->role = 'admin';
        $admin->save();

        $pembaca = User::firstOrCreate(
            ['email' => 'pembaca@example.test'],
            [
                'name' => 'Pembaca Uji',
                'password' => Hash::make('BacaWeb123!'),
            ],
        );
        $pembaca->role = 'pembaca';
        $pembaca->save();
    }
}
