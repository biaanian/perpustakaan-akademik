@extends('layouts.app')

@section('title', 'Data Anggota')
@section('subtitle', 'Kelola data anggota perpustakaan sekolah di sini.')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <form method="GET" class="form-inline">
                <input type="text" name="cari" value="{{ $keyword }}" class="form-control mr-2" placeholder="Cari nama / email / no HP">
                <button class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i> Cari</button>
            </form>
            <a href="{{ route('anggota.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Anggota</a>
        </div>

        <div class="table-modern-wrap"><table class="table table-bordered table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($anggota as $a)
                <tr>
                    <td>{{ $loop->iteration + ($anggota->currentPage() - 1) * $anggota->perPage() }}</td>
                    <td>
                        <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;background:var(--blue-100);color:var(--blue-600);font-size:11px;font-weight:600;margin-right:8px;">
                            {{ strtoupper(substr($a->nama, 0, 1)) }}
                        </span>
                        {{ $a->nama }}
                    </td>
                    <td>{{ $a->alamat }}</td>
                    <td>{{ $a->no_hp }}</td>
                    <td>{{ $a->email }}</td>
                    <td>
                        <a href="{{ route('anggota.edit', $a) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('anggota.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada data anggota.</td></tr>
                @endforelse
            </tbody>
        </table></div>

        {{ $anggota->links() }}
    </div>
</div>
@endsection
