<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $peminjamans = [
            ['id_user' => 1, 'id_barang' => 1, 'tanggal_pinjam' => '2026-05-11', 'tanggal_kembali' => '2026-05-15', 'status' => 'Dipinjam'],
            ['id_user' => 2, 'id_barang' => 2, 'tanggal_pinjam' => '2026-05-10', 'tanggal_kembali' => '2026-05-12', 'status' => 'Dikembalikan'],
        ];

        foreach ($peminjamans as $peminjaman) {
            \App\Models\Peminjaman::create($peminjaman);
        }
    }
}
