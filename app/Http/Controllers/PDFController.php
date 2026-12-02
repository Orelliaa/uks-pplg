<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function exportSiswa()
    {
        $students = Siswa::orderBy('nama')->get();

        return Pdf::loadView('pdf.siswa', compact('students'))
            ->setPaper('a4', 'portrait')
            ->download('data-siswa-uks.pdf');
    }

    public function exportObat()
    {
        $medicines = Obat::orderBy('nama_obat')->get();

        return Pdf::loadView('pdf.obat', compact('medicines'))
            ->setPaper('a4', 'portrait')
            ->download('data-obat-uks.pdf');
    }
}