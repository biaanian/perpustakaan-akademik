@extends('layouts.app')

@section('title', 'Peminjaman & Pengembalian')
@section('subtitle', 'Pantau siapa saja yang sedang meminjam buku, dan proses pengembaliannya di sini.')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <form method="GET" class="form-inline">
                <input type="text" name="cari" value="{{ $keyword }}" class="form-control mr-2" placeholder="Cari nama anggota / judul buku">
                <button class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i> Cari</button>
            </form>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Transaksi Peminjaman</a>
        </div>

        <div class="table-modern-wrap"><table class="table table-bordered table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali (rencana)</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $p)
                <tr>
                    <td>{{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}</td>
                    <td>
                        <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;background:var(--blue-100);color:var(--blue-600);font-size:11px;font-weight:600;margin-right:8px;">
                            {{ strtoupper(substr($p->anggota->nama, 0, 1)) }}
                        </span>
                        {{ $p->anggota->nama }}
                    </td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d-m-Y') : '-' }}</td>
                    <td>
                        @if ($p->status === 'Dipinjam')
                            <span class="badge badge-warning">Dipinjam</span>
                        @else
                            <span class="badge badge-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        @if ($p->status === 'Dipinjam')
                            <a href="{{ route('pengembalian.create', $p) }}" class="btn btn-sm btn-success">
                                <i class="fa-solid fa-rotate-left"></i> Kembalikan
                            </a>
                        @else
                            <span class="text-muted small">
                                Denda: Rp {{ number_format($p->pengembalian->denda ?? 0, 0, ',', '.') }}
                            </span>
                        @endif
                        <form action="{{ route('peminjaman.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada transaksi peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table></div>

        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
