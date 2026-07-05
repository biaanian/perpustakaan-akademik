@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('subtitle', 'Perbarui data anggota ini bila ada perubahan.')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('anggota.update', $anggota) }}">
            @csrf
            @method('PUT')
            @include('anggota._form')
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
