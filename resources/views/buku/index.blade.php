@extends('layouts.app')

@section('title', 'Data Buku')
@section('subtitle', 'Kelola koleksi buku perpustakaan — tambah, ubah, atau hapus dengan mudah.')

@section('content')

@php $stokHabis = \App\Models\Buku::where('stok', 0)->count(); @endphp
@if ($stokHabis > 0)
<div class="alert" style="background: var(--red-100); color: #b91c1c;">
    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
    Ada <strong>{{ $stokHabis }}</strong> judul buku yang stoknya habis. Segera tambah stok atau ganti koleksi.
</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:10px;">
            <form method="GET" class="form-inline">
                <input type="text" name="cari" value="{{ $keyword }}" class="form-control mr-2" placeholder="Cari judul / penulis / kode buku">
                <select name="filter" class="form-control mr-2" onchange="this.form.submit()">
                    <option value="">Semua Stok</option>
                    <option value="tersedia" {{ $filter === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ $filter === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
                <button class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i> Cari</button>
            </form>
            <div>
                <a href="{{ route('buku.export.pdf') }}" class="btn btn-secondary"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                <a href="{{ route('buku.export.excel') }}" class="btn btn-secondary"><i class="fa-solid fa-file-excel"></i> Excel</a>
                <a href="{{ route('buku.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Buku</a>
            </div>
        </div>

        <div class="table-modern-wrap"><table class="table table-bordered table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Cover</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $b)
                <tr>
                    <td>{{ $loop->iteration + ($buku->currentPage() - 1) * $buku->perPage() }}</td>
                    <td>
                        @if ($b->cover)
                            <img src="{{ asset('storage/' . $b->cover) }}" alt="{{ $b->judul }}" style="width:40px;height:56px;object-fit:cover;border-radius:6px;">
                        @else
                            <div style="width:40px;height:56px;background:var(--blue-50);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--blue-300,#93c5fd);">
                                <i class="fa-solid fa-book"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $b->kode_buku }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->penerbit }}</td>
                    <td>{{ $b->tahun }}</td>
                    <td>
                        @if ($b->stok > 0)
                            <span class="badge badge-success">{{ $b->stok }}</span>
                        @else
                            <span class="badge badge-danger">Habis</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('buku.edit', $b) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="{{ route('buku.qrcode', $b) }}" class="btn btn-sm btn-secondary" title="QR Code"><i class="fa-solid fa-qrcode"></i></a>
                        <a href="{{ route('buku.barcode', $b) }}" class="btn btn-sm btn-secondary" title="Barcode"><i class="fa-solid fa-barcode"></i></a>
                        <form action="{{ route('buku.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table></div>

        {{ $buku->links() }}
    </div>
</div>
@endsection
