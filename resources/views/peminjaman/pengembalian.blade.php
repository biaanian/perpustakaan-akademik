@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('subtitle', 'Proses pengembalian buku dan hitung denda otomatis bila terlambat.')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="p-3 mb-4" style="background: var(--blue-50); border-radius: 12px;">
            <p class="mb-1"><i class="fa-solid fa-user text-primary mr-2"></i><strong>Anggota:</strong> {{ $peminjaman->anggota->nama }}</p>
            <p class="mb-1"><i class="fa-solid fa-book text-primary mr-2"></i><strong>Buku:</strong> {{ $peminjaman->buku->judul }}</p>
            <p class="mb-1"><i class="fa-solid fa-calendar-day text-primary mr-2"></i><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d-m-Y') }}</p>
            <p class="mb-0"><i class="fa-solid fa-calendar-check text-primary mr-2"></i><strong>Rencana Kembali:</strong> {{ $peminjaman->tgl_kembali ? \Carbon\Carbon::parse($peminjaman->tgl_kembali)->format('d-m-Y') : '-' }}</p>
        </div>
        <small class="text-muted d-block mb-3"><i class="fa-solid fa-circle-info mr-1"></i> Denda dihitung otomatis Rp 1.000 / hari keterlambatan.</small>
        <form method="POST" action="{{ route('pengembalian.store', $peminjaman) }}">
            @csrf
            <div class="form-group">
                <label>Tanggal Kembali Aktual</label>
                <input type="date" name="tgl_kembali_aktual" class="form-control" value="{{ old('tgl_kembali_aktual', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label>Keterangan (opsional)</label>
                <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
            </div>
            <button class="btn btn-success">Proses Pengembalian</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
