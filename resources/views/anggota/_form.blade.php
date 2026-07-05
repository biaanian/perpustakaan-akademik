<div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $anggota->nama ?? '') }}" required>
</div>
<div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control" required>{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
</div>
<div class="form-group">
    <label>No HP</label>
    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $anggota->no_hp ?? '') }}" required>
</div>
<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $anggota->email ?? '') }}" required>
</div>
