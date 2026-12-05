@extends('layouts.publik')

@section('judul', 'Ulasan Sudah Ada')

@section('isi')
    <h1 class="h3">Pemesanan ini sudah memiliki ulasan</h1>
    <p>Ulasan lain sudah tersimpan. Komentar Anda di bawah ini tidak dikirim.</p>
    <label for="komentar_sebelumnya" class="form-label">Komentar yang belum dikirim</label>
    <textarea id="komentar_sebelumnya" class="form-control mb-3" rows="4" readonly>@if (is_string($komentarLama ?? null)){{ $komentarLama }}@endif</textarea>
    <a href="{{ route('mahasiswa.pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-kostku-outline py-3">Kembali ke status pemesanan</a>
@endsection
