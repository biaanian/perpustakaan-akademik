@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('subtitle', 'Isi data buku baru yang akan masuk ke rak perpustakaan.')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
            @csrf
            @include('buku._form', ['buku' => null])
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
