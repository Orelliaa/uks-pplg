<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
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
        <div class="page-head">
            <div>
                <h1 class="page-title">Data Siswa</h1>
                <p class="muted">Daftar siswa yang terdaftar di UKS</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('students.create') }}">+ Tambah Siswa</a>
            @endif
        </div>

        <form method="GET" action="{{ route('students.index') }}" class="search">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama siswa...">
            <button class="btn btn-ghost" type="submit">Cari</button>
        </form>

        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->nama }}</td>
                            <td>{{ $student->kelas }}</td>
                            <td>{{ $student->jurusan }}</td>
                            <td>{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $student->no_hp ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="actions">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('students.edit', $student) }}">Ubah</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}"
                                          onsubmit="return confirm('Hapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $students->links() }}</div>
    </main>

    <footer class="footer">UKS Digital · Pra PKL 2026/2027</footer>
</body>
</html>