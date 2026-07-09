<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat 1 akun admin default untuk Platform Tutorial Pemrograman.
     * Akun ini digunakan untuk login ke dashboard admin (web).
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada agar tidak duplikat saat re-seed
        User::firstOrCreate(
            ['email' => 'admin@platform.com'],
            [
                'name'     => 'Admin Platform',
                'email'    => 'admin@platform.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        $this->command->info('✅ Admin seeder berhasil: admin@platform.com / admin123');
    }
}
