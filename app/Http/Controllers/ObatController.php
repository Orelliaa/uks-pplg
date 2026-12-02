<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', '');

        $medicines = Obat::when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('nama_obat')
            ->paginate(10)
            ->withQueryString();

        $kategoriList = Obat::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('medicines.index', compact('medicines', 'kategori', 'kategoriList'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        Obat::create($this->validated($request));

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Obat $medicine)
    {
        $medicine->update($this->validated($request));

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $medicine)
    {
        if ($medicine->kunjungan()->exists()) {
            return back()->with('error', 'Obat ini sudah pernah dipakai di kunjungan, tidak bisa dihapus.');
        }

        $medicine->delete();

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
        ]);
    }
}