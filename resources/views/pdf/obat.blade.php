<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat UKS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Data Obat &amp; P3K UKS</h2>
    <p>Dicetak: {{ now()->format('d M Y H:i') }} WITA</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Jumlah Stok</th>
                <th>Satuan</th>
                <th>Kadaluarsa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicines as $medicine)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $medicine->nama_obat }}</td>
                    <td>{{ $medicine->kategori }}</td>
                    <td>{{ $medicine->jumlah_stok }}</td>
                    <td>{{ $medicine->satuan }}</td>
                    <td>{{ $medicine->tanggal_kadaluarsa?->format('d M Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>