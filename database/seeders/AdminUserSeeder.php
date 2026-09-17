<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat satu akun administrator supaya environment baru bisa dimasuki.
 * Route pendaftaran mandiri sudah dicabut, jadi tanpa akun ini tidak ada
 * cara masuk sama sekali.
 *
 * Kredensial dibaca dari environment dan tidak pernah ditulis di berkas ini.
 * Jalankan seperti ini:
 *
 *   ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='...' php artisan db:seed
 *
 * Bila kedua variabel tidak diisi, seeder dilewati dengan pesan, bukan
 * membuat akun berkata sandi default yang gampang ditebak.
 */
class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = env('ADMIN_EMAIL');
        $sandi = env('ADMIN_PASSWORD');

        if (empty($email) || empty($sandi)) {
            $this->command->warn(
                'AdminUserSeeder dilewati: setel ADMIN_EMAIL dan ADMIN_PASSWORD untuk membuat akun administrator.'
            );

            return;
        }

        if (strlen($sandi) < 12) {
            $this->command->error('AdminUserSeeder dibatalkan: ADMIN_PASSWORD minimal 12 karakter.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($sandi),
                'role' => 'administrator',
            ]
        );

        $this->command->info('Akun administrator siap: ' . $user->email);
    }
}
