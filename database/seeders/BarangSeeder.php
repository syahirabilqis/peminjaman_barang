<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            ['nama_barang' => 'Laptop', 'kategori' => 'Elektronik', 'stok' => 5, 'kondisi' => 'Baik'],
            ['nama_barang' => 'Proyektor', 'kategori' => 'Elektronik', 'stok' => 2, 'kondisi' => 'Baik'],
            ['nama_barang' => 'Kamera', 'kategori' => 'Multimedia', 'stok' => 3, 'kondisi' => 'Baik'],
        ];

        foreach ($barangs as $barang) {
            \App\Models\Barang::create($barang);
        }
    }
}
