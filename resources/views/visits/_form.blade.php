@php $v = $visit ?? null; @endphp

@csrf
@if ($v)
    @method('PUT')
@endif

<div class="grid-2">
    <div class="field">
        <label for="siswa_id">Siswa</label>
        <select id="siswa_id" name="siswa_id" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected(old('siswa_id', $v?->siswa_id) == $student->id)>
                    {{ $student->nama }} ({{ $student->kelas }})
                </option>
            @endforeach
        </select>
        @error('siswa_id') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div class="field">
        <label for="obat_id">Obat / Perlengkapan</label>
        <select id="obat_id" name="obat_id" required>
            <option value="">-- Pilih Obat --</option>
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" @selected(old('obat_id', $v?->obat_id) == $medicine->id)>
                    {{ $medicine->nama_obat }} (stok: {{ $medicine->jumlah_stok }} {{ $medicine->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div class="field">
        <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
        <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan"
               value="{{ old('tanggal_kunjungan', $v?->tanggal_kunjungan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        @error('tanggal_kunjungan') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div class="field">
        <label for="jumlah_obat">Jumlah Obat Diberikan</label>
        <input id="jumlah_obat" type="number" name="jumlah_obat" min="1"
               value="{{ old('jumlah_obat', $v?->jumlah_obat ?? 1) }}" required>
        @error('jumlah_obat') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div class="field full">
        <label for="keluhan">Keluhan</label>
        <textarea id="keluhan" name="keluhan" rows="3" required>{{ old('keluhan', $v?->keluhan) }}</textarea>
        @error('keluhan') <small class="err">{{ $message }}</small> @enderror
    </div>
</div>

<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('visits.index') }}">Batal</a>
    <button class="btn btn-primary" type="submit">Simpan</button>
</div>