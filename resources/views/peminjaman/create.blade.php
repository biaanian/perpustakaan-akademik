@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')
@section('subtitle', 'Catat buku yang dipinjam oleh anggota.')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('peminjaman.store') }}">
            @csrf
            <div class="form-group">
                <label>Anggota</label>
                <select name="anggota_id" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Buku</label>
                <select name="buku_id" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($buku as $b)
                        <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }} (stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
                @if ($buku->isEmpty())
                    <small class="text-danger">Tidak ada buku dengan stok tersedia saat ini.</small>
                @endif
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label>Tanggal Rencana Kembali</label>
                <input type="date" name="tgl_kembali" class="form-control" value="{{ old('tgl_kembali') }}">
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
