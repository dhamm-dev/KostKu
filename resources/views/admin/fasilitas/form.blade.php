@extends('layouts.admin')

@section('judul', $fasilitas->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('isi')
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            @if ($fasilitas->exists)
                <h1 class="h3 mb-3">Ubah fasilitas</h1>
            @else
                <h1 class="h3 mb-3">Tambah fasilitas</h1>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($fasilitas->exists)
                <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas->id_fasilitas) }}">
                @method('PUT')
            @else
                <form method="POST" action="{{ route('admin.fasilitas.store') }}">
            @endif
                @csrf
                <div class="mb-4">
                    <label for="nama_fasilitas" class="form-label">Nama fasilitas</label>
                    <input class="form-control" id="nama_fasilitas" name="nama_fasilitas" type="text" maxlength="100" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" required>
                </div>
                <fieldset class="mb-4">
                    <legend class="fs-6">Ikon <span class="text-body-secondary">(opsional)</span></legend>
                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <label class="border rounded p-3 d-flex align-items-center gap-2 h-100">
                                <input class="form-check-input mt-0" type="radio" name="ikon" value="" @if (! old('ikon', $fasilitas->ikon)) checked @endif>
                                Tanpa ikon
                            </label>
                        </div>
                        @foreach ($ikonTersedia as $path => $nama)
                            <div class="col-12 col-sm-6">
                                <label class="border rounded p-3 d-flex align-items-center gap-2 h-100">
                                    <input class="form-check-input mt-0" type="radio" name="ikon" value="{{ $path }}" @if (old('ikon', $fasilitas->ikon) === $path) checked @endif>
                                    <img src="{{ asset('assets/ikon/'.$path) }}" width="24" height="24" alt="">
                                    {{ $nama }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary py-2" type="submit">Simpan</button>
                    <a class="btn btn-outline-secondary py-2" href="{{ route('admin.fasilitas.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
