@extends('layouts.admin')

@section('judul', 'Fasilitas')

@section('isi')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Fasilitas</h1>
            <p class="text-body-secondary mb-0">Kelola pilihan fasilitas yang dapat digunakan pada kost.</p>
        </div>
        <a class="btn btn-primary py-2" href="{{ route('admin.fasilitas.create') }}">Tambah fasilitas</a>
    </div>

    @if ($fasilitas->isEmpty())
        <div class="alert alert-secondary">Belum ada fasilitas. Tambahkan fasilitas untuk mulai mengelolanya.</div>
    @else
        <div class="table-responsive bg-white rounded border">
            <table class="table align-middle mb-0">
                <thead><tr><th scope="col">Fasilitas</th><th scope="col">Ikon</th><th scope="col">Tindakan</th></tr></thead>
                <tbody>
                    @foreach ($fasilitas as $item)
                        <tr>
                            <td>{{ $item->nama_fasilitas }}</td>
                            <td>
                                @if ($item->ikon && isset($ikonTersedia[$item->ikon]))
                                    <img src="{{ asset('assets/ikon/'.$item->ikon) }}" width="24" height="24" alt="">
                                    <span class="ms-1">{{ $ikonTersedia[$item->ikon] }}</span>
                                @else
                                    <span class="text-body-secondary">Tidak ada ikon</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-outline-primary py-2" href="{{ route('admin.fasilitas.edit', $item->id_fasilitas) }}">Ubah <span class="visually-hidden">{{ $item->nama_fasilitas }}</span></a>
                                    <form method="POST" action="{{ route('admin.fasilitas.destroy', $item->id_fasilitas) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger py-2" type="submit">Hapus <span class="visually-hidden">{{ $item->nama_fasilitas }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
