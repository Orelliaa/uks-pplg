@if (isset($medicine))
    @method('PUT')
@endif
@csrf

<div class="field">
    <label>Nama Obat / Perlengkapan</label>
    <input type="text" name="nama_obat" value="{{ old('nama_obat', $medicine->nama_obat ?? '') }}" required>
</div>
<div class="field">
    <label>Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori', $medicine->kategori ?? '') }}" required>
</div>
<div class="field">
    <label>Jumlah Stok</label>
    <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $medicine->jumlah_stok ?? 0) }}" required>
</div>
<div class="field">
    <label>Satuan</label>
    <input type="text" name="satuan" value="{{ old('satuan', $medicine->satuan ?? '') }}" required>
</div>
<div class="field">
    <label>Tanggal Kadaluarsa (opsional)</label>
    <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', isset($medicine) ? $medicine->tanggal_kadaluarsa?->format('Y-m-d') : '') }}">
</div>