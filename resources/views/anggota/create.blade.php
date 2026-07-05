@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('subtitle', 'Daftarkan anggota baru perpustakaan.')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('anggota.store') }}">
            @csrf
            @include('anggota._form', ['anggota' => null])
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
