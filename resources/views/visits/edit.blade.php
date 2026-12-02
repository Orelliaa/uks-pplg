<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kunjungan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logo-uks.png') }}" alt="Logo UKS">
            <span>UKS Digital</span>
        </a>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('students.index') }}">Siswa</a>
            <a href="{{ route('medicines.index') }}">Obat</a>
            <a class="active" href="{{ route('visits.index') }}">Kunjungan</a>
        </nav>
        <div class="user-box">
            <span>{{ auth()->user()->name }} <small>({{ auth()->user()->role }})</small></span>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari aplikasi?')">
                @csrf
                <button class="btn-logout" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h1 class="page-title">Ubah Data Kunjungan</h1>
        <form action="{{ route('visits.update', $visit) }}" method="POST" class="card form">
            @csrf
            @method('PUT')
            <div class="field">
                <label>Siswa</label>
                <select name="siswa_id" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('siswa_id', $visit->siswa_id) == $student->id)>
                            {{ $student->nama }} ({{ $student->kelas }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id') <small class="err">{{ $message }}</small> @enderror
            </div>
            <div class="field">
                <label>Obat / Perlengkapan</label>
                <select name="obat_id" required>
                    <option value="">-- Pilih Obat --</option>
                    @foreach ($medicines as $medicine)
                        <option value="{{ $medicine->id }}" @selected(old('obat_id', $visit->obat_id) == $medicine->id)>
                            {{ $medicine->nama_obat }} (stok: {{ $medicine->jumlah_stok }} {{ $medicine->satuan }})
                        </option>
                    @endforeach
                </select>
                @error('obat_id') <small class="err">{{ $message }}</small> @enderror
            </div>
            <div class="field">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $visit->tanggal_kunjungan->format('Y-m-d')) }}" required>
                @error('tanggal_kunjungan') <small class="err">{{ $message }}</small> @enderror
            </div>
            <div class="field">
                <label>Jumlah Obat Diberikan</label>
                <input type="number" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', $visit->jumlah_obat) }}" required>
                @error('jumlah_obat') <small class="err">{{ $message }}</small> @enderror
            </div>
            <div class="field">
                <label>Keluhan</label>
                <textarea name="keluhan" rows="3" required>{{ old('keluhan', $visit->keluhan) }}</textarea>
                @error('keluhan') <small class="err">{{ $message }}</small> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-ghost" href="{{ route('visits.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>