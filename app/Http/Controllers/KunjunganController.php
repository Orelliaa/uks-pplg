<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class KunjunganController extends Controller
{
    public function index()
    {
        $visits = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('tanggal_kunjungan')
            ->paginate(10);

        return view('visits.index', compact('visits'));
    }

    public function create()
    {
        return view('visits.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $this->ensureStockAvailable($obat, $data['jumlah_obat']);

            $obat->decrement('jumlah_stok', $data['jumlah_obat']);
            Kunjungan::create($data);
        });

        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil dicatat dan stok obat diperbarui.');
    }

    public function edit(Kunjungan $visit)
    {
        return view('visits.edit', ['visit' => $visit] + $this->formData());
    }

    public function update(Request $request, Kunjungan $visit)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($visit, $data) {
            Obat::where('id', $visit->obat_id)->increment('jumlah_stok', $visit->jumlah_obat);

            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $this->ensureStockAvailable($obat, $data['jumlah_obat']);

            $obat->decrement('jumlah_stok', $data['jumlah_obat']);
            $visit->update($data);
        });

        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil diubah dan stok obat disesuaikan.');
    }

    public function destroy(Kunjungan $visit)
    {
        DB::transaction(function () use ($visit) {
            Obat::where('id', $visit->obat_id)->increment('jumlah_stok', $visit->jumlah_obat);
            $visit->delete();
        });

        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil dihapus dan stok obat dikembalikan.');
    }

    public function exportPdf()
    {
        $visits = Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan')
            ->get();

        return Pdf::loadView('visits.pdf', compact('visits'))
            ->setPaper('a4', 'landscape')
            ->download('riwayat-kunjungan-uks.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new KunjunganExport, 'riwayat-kunjungan-uks.xlsx');
    }

    private function ensureStockAvailable(Obat $obat, int $jumlah): void
    {
        if ($obat->jumlah_stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} hanya tersisa {$obat->jumlah_stok} {$obat->satuan}.",
            ]);
        }
    }

    private function formData(): array
    {
        return [
            'students' => Siswa::orderBy('nama')->get(),
            'medicines' => Obat::orderBy('nama_obat')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:255'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ]);
    }
}