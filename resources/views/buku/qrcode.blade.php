@extends('layouts.app')

@section('title', 'QR Code Buku')
@section('subtitle', 'Kode QR ini bisa ditempel di sampul buku untuk pemindaian cepat.')

@section('content')
<div class="card" style="max-width: 380px;">
    <div class="card-body text-center">
        <h5 class="mb-1">{{ $buku->judul }}</h5>
        <p class="text-muted mb-3">{{ $buku->kode_buku }}</p>
        <div class="p-3" style="background:#fff; display:inline-block; border:1px solid var(--slate-200); border-radius:12px;">
            {!! $qr !!}
        </div>
        <div class="mt-3">
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
