<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Kunjungan UKS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Riwayat Kunjungan UKS</h2>
    <p>Dicetak: {{ now()->format('d M Y H:i') }} WITA</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($visits as $visit)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $visit->tanggal_kunjungan->format('d M Y') }}</td>
                    <td>{{ $visit->siswa->nama }}</td>
                    <td>{{ $visit->siswa->kelas }}</td>
                    <td>{{ $visit->keluhan }}</td>
                    <td>{{ $visit->obat->nama_obat }}</td>
                    <td>{{ $visit->jumlah_obat }} {{ $visit->obat->satuan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>