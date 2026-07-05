@extends('layouts.app')

@section('title', 'Pengembalian')
@section('subtitle', 'Daftar buku yang sedang dipinjam dan siap diproses pengembaliannya.')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:10px;">
            <form method="GET" class="form-inline">
                <input type="text" name="cari" value="{{ $keyword }}" class="form-control mr-2" placeholder="Cari nama anggota / judul buku">
                <button class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i> Cari</button>
            </form>
        </div>

        <div class="table-modern-wrap"><table class="table table-bordered table-hover table-striped">
            <thead class="thead-light">
                <tr><th>#</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Rencana Kembali</th><th width="160">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $p)
                @php($telat = $p->tgl_kembali && \Carbon\Carbon::parse($p->tgl_kembali)->isPast())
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
                    <td>
                        {{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d-m-Y') : '-' }}
                        @if ($telat)<span class="badge badge-danger ml-1">Terlambat</span>@endif
                    </td>
                    <td>
                        <a href="{{ route('pengembalian.create', $p) }}" class="btn btn-sm btn-success">
                            <i class="fa-solid fa-rotate-left"></i> Kembalikan
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Tidak ada buku yang sedang dipinjam.</td></tr>
                @endforelse
            </tbody>
        </table></div>

        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
