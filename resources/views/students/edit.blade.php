<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Siswa</title>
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
            <a class="active" href="{{ route('students.index') }}">Siswa</a>
            <a href="{{ route('medicines.index') }}">Obat</a>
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
        <h1 class="page-title">Ubah Data Siswa</h1>
        <form action="{{ route('students.update', $student) }}" method="POST" class="card form">
            @csrf
            @method('PUT')
            <div class="field">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $student->nama) }}" required>
            </div>
            <div class="field">
                <label>Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas', $student->kelas) }}" required>
            </div>
            <div class="field">
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="{{ old('jurusan', $student->jurusan) }}" required>
            </div>
            <div class="field">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="L" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="field">
                <label>No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $student->no_hp) }}">
            </div>
            <div class="form-actions">
                <a class="btn btn-ghost" href="{{ route('students.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>