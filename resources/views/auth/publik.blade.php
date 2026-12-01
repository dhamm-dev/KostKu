@extends('auth.layout')

@section('judul', 'Beranda')

@section('isi')
    <h1 class="h3">KOSTKU</h1>
    <p>Halaman publik sedang disiapkan.</p>
    <p><a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('registrasi') }}">Daftar</a></p>
@endsection
