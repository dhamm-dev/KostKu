@extends('auth.layout')

@section('judul', 'Dasbor Mahasiswa')

@section('isi')
    <h1 class="h3">Dasbor Mahasiswa</h1>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary mt-3">Keluar</button>
    </form>
@endsection
