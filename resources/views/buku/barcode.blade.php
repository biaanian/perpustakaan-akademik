@extends('layouts.app')

@section('title', 'Barcode Buku')
@section('subtitle', 'Barcode Code-128 untuk label rak dan pemindaian di kasir peminjaman.')

@section('content')
<div class="card" style="max-width: 420px;">
    <div class="card-body text-center">
        <h5 class="mb-1">{{ $buku->judul }}</h5>
        <p class="text-muted mb-3">{{ $buku->kode_buku }}</p>
        <div class="p-3" style="background:#fff; display:inline-block; border:1px solid var(--slate-200); border-radius:12px;">
            <img src="data:image/png;base64,{{ $barcode }}" alt="Barcode {{ $buku->kode_buku }}">
        </div>
        <div class="mt-3">
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
