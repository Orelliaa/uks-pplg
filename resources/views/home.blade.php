<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logo-uks.png') }}" alt="Logo UKS">
            <span>UKS Digital</span>
        </a>
        <nav class="nav-links">
            <a class="active" href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('students.index') }}">Siswa</a>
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
        <section class="card hero">
            <div>
                <h1 class="page-title">Selamat datang di UKS Digital</h1>
                <p class="muted">Pencatatan siswa, stok obat, dan kunjungan UKS SMK Telkom Banjarbaru.</p>
            </div>
            <div class="btn-group">
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-primary" href="{{ route('visits.create') }}">+ Catat Kunjungan</a>
                @endif
                <a class="btn btn-ghost" href="{{ route('visits.index') }}">Lihat Riwayat</a>
            </div>
        </section>

        <section class="stats">
            <div class="card stat">
                <span class="muted">Total Siswa</span>
                <strong class="count">{{ $totalSiswa }}</strong>
            </div>
            <div class="card stat">
                <span class="muted">Jenis Obat &amp; P3K</span>
                <strong class="count">{{ $totalObat }}</strong>
            </div>
            <div class="card stat">
                <span class="muted">Total Kunjungan</span>
                <strong class="count">{{ $totalKunjungan }}</strong>
            </div>
            <div class="card stat">
                <span class="muted">Kunjungan Hari Ini</span>
                <strong class="count">{{ $todayCount }}</strong>
            </div>
        </section>

        <section class="card table-wrap">
            <div class="section-head">
                <h2>Kunjungan Terbaru</h2>
                <a class="btn btn-sm btn-ghost" href="{{ route('visits.index') }}">Semua</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestVisits as $visit)
                        <tr>
                            <td>{{ $visit->tanggal_kunjungan->format('d M Y') }}</td>
                            <td>{{ $visit->siswa->nama }}</td>
                            <td>{{ $visit->keluhan }}</td>
                            <td>{{ $visit->obat->nama_obat }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">Belum ada kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>