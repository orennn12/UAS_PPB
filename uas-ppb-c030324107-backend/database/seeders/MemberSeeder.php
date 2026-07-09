<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    /**
     * Membuat 3 contoh data member untuk Platform Tutorial Pemrograman.
     * id_member di-generate otomatis oleh boot() di Model Member (M001, M002, dst).
     */
    public function run(): void
    {
        $members = [
            // Member 1 — data dari soal dosen
            [
                'user' => [
                    'name'     => 'FAHRA RAGITA',
                    'email'    => 'fahraragita@gmail.com',
                    'password' => Hash::make('member123'),
                    'role'     => 'member',
                ],
                'member' => [
                    'nama'     => 'FAHRA RAGITA',
                    'alamat'   => 'Jln.Dipatukur 112-114',
                    'kota'     => 'Bandung',
                    'kodepos'  => '40132',
                    'email'    => 'fahraragita@gmail.com',
                    'hp'       => '08123456789',
                ],
            ],

            // Member 2 — data dummy
            [
                'user' => [
                    'name'     => 'BUDI SANTOSO',
                    'email'    => 'budisantoso@gmail.com',
                    'password' => Hash::make('member123'),
                    'role'     => 'member',
                ],
                'member' => [
                    'nama'     => 'BUDI SANTOSO',
                    'alamat'   => 'Jl. Sudirman No. 45',
                    'kota'     => 'Jakarta',
                    'kodepos'  => '10220',
                    'email'    => 'budisantoso@gmail.com',
                    'hp'       => '08234567890',
                ],
            ],

            // Member 3 — data dummy
            [
                'user' => [
                    'name'     => 'SITI RAHAYU',
                    'email'    => 'sitirahayu@gmail.com',
                    'password' => Hash::make('member123'),
                    'role'     => 'member',
                ],
                'member' => [
                    'nama'     => 'SITI RAHAYU',
                    'alamat'   => 'Jl. Gatot Subroto No. 12',
                    'kota'     => 'Surabaya',
                    'kodepos'  => '60271',
                    'email'    => 'sitirahayu@gmail.com',
                    'hp'       => '08345678901',
                ],
            ],
        ];

        foreach ($members as $data) {
            // Buat atau ambil user yang sudah ada (hindari duplikat)
            $user = User::firstOrCreate(
                ['email' => $data['user']['email']],
                $data['user']
            );

            // Buat data member jika belum ada untuk user ini
            if (!$user->member) {
                $user->member()->create($data['member']);
            }
        }

        $this->command->info('✅ Member seeder berhasil: 3 member dibuat (password: member123)');
    }
}
