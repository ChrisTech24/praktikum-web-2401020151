<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Buat akun uji lokal untuk dua peran tanpa menyimpan kata sandi di repositori.
     *
     * Kata sandi dibaca dari SEED_ADMIN_PASSWORD / SEED_PEMBACA_PASSWORD pada .env lokal.
     * Jika tidak diatur, kata sandi acak dibuat dan hanya ditampilkan sekali di terminal.
     */
    public function run(): void
    {
        $this->seedAkun(
            email: 'admin@example.test',
            nama: 'Admin Uji',
            role: 'admin',
            envKey: 'SEED_ADMIN_PASSWORD',
        );

        $this->seedAkun(
            email: 'pembaca@example.test',
            nama: 'Pembaca Uji',
            role: 'pembaca',
            envKey: 'SEED_PEMBACA_PASSWORD',
        );
    }

    private function seedAkun(string $email, string $nama, string $role, string $envKey): void
    {
        $dariEnv = env($envKey);
        $password = is_string($dariEnv) && $dariEnv !== '' ? $dariEnv : Str::password(16);

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $nama,
                'password' => Hash::make($password),
            ],
        );
        $user->role = $role;
        $user->save();

        if (! is_string($dariEnv) || $dariEnv === '') {
            $this->command?->warn("Kata sandi acak untuk {$email} ({$role}): {$password}");
            $this->command?->line("Atur {$envKey} di .env lokal bila ingin kata sandi tetap.");
        }
    }
}
