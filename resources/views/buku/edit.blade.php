@extends('layouts.app')

@section('title', 'Edit Buku')
@section('subtitle', 'Perbarui informasi buku ini bila ada perubahan.')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('buku.update', $buku) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('buku._form')
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
