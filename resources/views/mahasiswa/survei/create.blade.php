@extends('layouts.publik')

@section('judul', 'Ajukan Survei')

@section('isi')
    <a href="{{ route('kost.show', $kost->id_kost) }}" class="d-inline-block py-3 mb-2">Kembali ke detail kost</a>
    <h1 class="h3">Ajukan survei</h1>
    <p>Untuk {{ $kost->nama_kost }}</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.survei.store', $kost->id_kost) }}" class="row g-3">
        @csrf
        <div class="col-12 col-md-6">
            <label for="tanggal_survei" class="form-label">Tanggal survei</label>
            <input id="tanggal_survei" name="tanggal_survei" type="date" class="form-control" value="{{ is_string(old('tanggal_survei')) ? old('tanggal_survei') : '' }}" required>
        </div>
        <div class="col-12 col-md-6">
            <label for="jam_survei" class="form-label">Jam survei</label>
            <input id="jam_survei" name="jam_survei" type="time" class="form-control" value="{{ is_string(old('jam_survei')) ? old('jam_survei') : '' }}" required>
        </div>
        <div class="col-12">
            <label for="catatan" class="form-label">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" class="form-control" rows="3">@if (is_string(old('catatan'))){{ old('catatan') }}@endif</textarea>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-kostku py-3">Kirim pengajuan</button>
            <a href="{{ route('mahasiswa.survei.index') }}" class="btn btn-kostku-outline py-3">Lihat survei saya</a>
        </div>
    </form>
@endsection
