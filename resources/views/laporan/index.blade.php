@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Ringkasan aktivitas perpustakaan dan unduhan laporan.')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #dbeafe; color: #1d4ed8;"><i class="fa-solid fa-book-open"></i></div>
        <div><h2>{{ $totalBuku }}</h2><p>Total Judul Buku</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;"><i class="fa-solid fa-users"></i></div>
        <div><h2>{{ $totalAnggota }}</h2><p>Total Anggota</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="fa-solid fa-right-left"></i></div>
        <div><h2>{{ $totalPeminjaman }}</h2><p>Total Transaksi Peminjaman</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #059669;"><i class="fa-solid fa-coins"></i></div>
        <div><h2>Rp {{ number_format($totalDendaTerkumpul, 0, ',', '.') }}</h2><p>Total Denda Terkumpul</p></div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-1">Unduh Laporan Data Buku</h6>
                <p class="text-muted small mb-3">Ekspor daftar buku lengkap dengan stok terkini.</p>
                <a href="{{ route('buku.export.pdf') }}" class="btn btn-secondary"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                <a href="{{ route('buku.export.excel') }}" class="btn btn-secondary"><i class="fa-solid fa-file-excel"></i> Excel</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-1">Peminjaman Bulan Ini</h6>
                <p class="text-muted small mb-2">Jumlah transaksi peminjaman pada bulan berjalan.</p>
                <h2 class="mb-0" style="font-family:'Poppins',sans-serif;">{{ $peminjamanBulanIni }} <span class="text-muted" style="font-size:14px;font-weight:400;">transaksi</span></h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h6 class="mb-3"><i class="fa-solid fa-triangle-exclamation text-danger mr-1"></i> Peminjaman Terlambat (Belum Dikembalikan)</h6>
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Rencana Kembali</th><th>Terlambat</th></tr>
            </thead>
            <tbody>
                @forelse ($terlambatBelumKembali as $t)
                <tr>
                    <td>{{ $t->anggota->nama }}</td>
                    <td>{{ $t->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_kembali)->format('d-m-Y') }}</td>
                    <td><span class="badge badge-danger">{{ \Carbon\Carbon::parse($t->tgl_kembali)->diffInDays(now()) }} hari</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Tidak ada peminjaman yang terlambat. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
