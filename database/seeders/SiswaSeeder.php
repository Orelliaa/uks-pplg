<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create(['nama' => 'Aurellia Tabitha', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'P']);
        Siswa::create(['nama' => 'Jacinda Janitra', 'kelas' => 'XI PPLG 2', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'P']);
        Siswa::create(['nama' => 'Justin Bieber', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'L']);
    }
}