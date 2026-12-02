<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Enumerable
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan')
            ->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama Siswa', 'Kelas', 'Jurusan', 'Keluhan', 'Obat', 'Jumlah', 'Satuan'];
    }

    public function map($visit): array
    {
        return [
            $visit->tanggal_kunjungan->format('d-m-Y'),
            $visit->siswa->nama,
            $visit->siswa->kelas,
            $visit->siswa->jurusan,
            $visit->keluhan,
            $visit->obat->nama_obat,
            $visit->jumlah_obat,
            $visit->obat->satuan,
        ];
    }
}