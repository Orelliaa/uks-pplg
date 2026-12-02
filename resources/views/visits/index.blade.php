<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kunjungan</title>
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
        <div class="page-head">
            <div>
                <h1 class="page-title">Riwayat Kunjungan UKS</h1>
                <p class="muted">Catatan siswa yang berkunjung dan obat yang diberikan</p>
            </div>
            <div class="btn-group">
                <a class="btn btn-ghost" href="{{ route('visits.export.pdf') }}">Export PDF</a>
                <a class="btn btn-ghost" href="{{ route('visits.export.excel') }}">Export Excel</a>
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-primary" href="{{ route('visits.create') }}">+ Catat Kunjungan</a>
                @endif
            </div>
        </div>

        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visits as $visit)
                        <tr>
                            <td>{{ $visit->tanggal_kunjungan->format('d M Y') }}</td>
                            <td>{{ $visit->siswa->nama }}</td>
                            <td>{{ $visit->siswa->kelas }}</td>
                            <td>{{ $visit->keluhan }}</td>
                            <td>{{ $visit->obat->nama_obat }}</td>
                            <td>{{ $visit->jumlah_obat }} {{ $visit->obat->satuan }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="actions">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('visits.edit', $visit) }}">Ubah</a>
                                    <form method="POST" action="{{ route('visits.destroy', $visit) }}"
                                          onsubmit="return confirm('Hapus catatan kunjungan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $visits->links() }}</div>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>