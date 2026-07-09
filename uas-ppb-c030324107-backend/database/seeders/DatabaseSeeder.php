<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Urutan penting: Admin dulu, baru Member
     * karena Member butuh tabel users sudah ada.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,  // 1. Buat akun admin
            MemberSeeder::class, // 2. Buat 3 contoh member
        ]);
    }
}
