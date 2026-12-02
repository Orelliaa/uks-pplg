@if (isset($student))
    @method('PUT')
@endif
@csrf

<div class="field">
    <label>Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $student->nama ?? '') }}" required>
</div>
<div class="field">
    <label>Kelas</label>
    <input type="text" name="kelas" value="{{ old('kelas', $student->kelas ?? '') }}" required>
</div>
<div class="field">
    <label>Jurusan</label>
    <input type="text" name="jurusan" value="{{ old('jurusan', $student->jurusan ?? '') }}" required>
</div>
<div class="field">
    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin" required>
        <option value="L" @selected(old('jenis_kelamin', $student->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
        <option value="P" @selected(old('jenis_kelamin', $student->jenis_kelamin ?? '') === 'P')>Perempuan</option>
    </select>
</div>
<div class="field">
    <label>No. HP</label>
    <input type="text" name="no_hp" value="{{ old('no_hp', $student->no_hp ?? '') }}">
</div>