<div class="form-group">
    <label>Kode Buku</label>
    <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku', $buku->kode_buku ?? '') }}" required>
</div>
<div class="form-group">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul ?? '') }}" required>
</div>
<div class="form-group">
    <label>Penulis</label>
    <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
</div>
<div class="form-group">
    <label>Penerbit</label>
    <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit ?? '') }}" required>
</div>
<div class="form-group">
    <label>Tahun</label>
    <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $buku->tahun ?? '') }}" required>
</div>
<div class="form-group">
    <label>Stok</label>
    <input type="number" name="stok" class="form-control" value="{{ old('stok', $buku->stok ?? 0) }}" required min="0">
</div>
<div class="form-group">
    <label>Cover Buku (opsional)</label>
    <input type="file" name="cover" class="form-control-file" accept="image/*">
    @isset($buku)
        @if ($buku->cover)
            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover saat ini" class="mt-2" style="height:90px; border-radius:8px; border:1px solid var(--slate-200);">
            <small class="d-block text-muted">Kosongkan jika tidak ingin mengganti cover.</small>
        @endif
    @endisset
</div>
