<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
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
            <a class="active" href="{{ route('medicines.index') }}">Obat</a>
            <a href="{{ route('visits.index') }}">Kunjungan</a>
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
        <h1 class="page-title">Tambah Obat</h1>
        <form action="{{ route('medicines.store') }}" method="POST" class="card form">
            @csrf
            <div class="field">
                <label>Nama Obat / Perlengkapan</label>
                <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required>
            </div>
            <div class="field">
                <label>Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" required>
            </div>
            <div class="field">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', 0) }}" required>
            </div>
            <div class="field">
                <label>Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan') }}" required>
            </div>
            <div class="field">
                <label>Tanggal Kadaluarsa (opsional)</label>
                <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}">
            </div>
            <div class="form-actions">
                <a class="btn btn-ghost" href="{{ route('medicines.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>