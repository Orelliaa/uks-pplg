<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Obat::create(['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jumlah_stok' => 50, 'satuan' => 'tablet']);
        Obat::create(['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'jumlah_stok' => 30, 'satuan' => 'tablet']);
        Obat::create(['nama_obat' => 'Plester Luka', 'kategori' => 'Perlengkapan P3K', 'jumlah_stok' => 100, 'satuan' => 'pcs']);
    }
}