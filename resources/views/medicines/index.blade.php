<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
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
        <div class="page-head">
            <div>
                <h1 class="page-title">Data Obat &amp; P3K</h1>
                <p class="muted">Obat dan perlengkapan yang tersedia di UKS</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('medicines.create') }}">+ Tambah Obat</a>
            @endif
        </div>

        <form method="GET" action="{{ route('medicines.index') }}" class="search">
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach ($kategoriList as $item)
                    <option value="{{ $item }}" @selected($kategori === $item)>{{ $item }}</option>
                @endforeach
            </select>
            <button class="btn btn-ghost" type="submit">Filter</button>
        </form>

        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Satuan</th>
                        <th>Kadaluarsa</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicines as $medicine)
                        <tr>
                            <td>{{ $medicine->nama_obat }}</td>
                            <td>{{ $medicine->kategori }}</td>
                            <td>{{ $medicine->jumlah_stok }}</td>
                            <td>{{ $medicine->satuan }}</td>
                            <td>{{ $medicine->tanggal_kadaluarsa?->format('d M Y') ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="actions">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('medicines.edit', $medicine) }}">Ubah</a>
                                    <form method="POST" action="{{ route('medicines.destroy', $medicine) }}"
                                          onsubmit="return confirm('Hapus data obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $medicines->links() }}</div>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>