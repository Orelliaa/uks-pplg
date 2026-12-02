<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'totalSiswa' => Siswa::count(),
            'totalObat' => Obat::count(),
            'totalKunjungan' => Kunjungan::count(),
            'todayCount' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(),
            'latestVisits' => Kunjungan::with(['siswa', 'obat'])
                ->orderByDesc('tanggal_kunjungan')
                ->take(5)
                ->get(),
        ]);
    }
}