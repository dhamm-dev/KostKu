@extends($layout)

@section('judul', 'Profil Saya')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="mb-4">
                <h1 class="h3 mb-1">Profil Saya</h1>
                <p class="kk-muted text-body-secondary mb-0">Lengkapi nama asli dan nomor HP aktif agar mudah dihubungi terkait survei maupun pemesanan kost.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="{{ $pengguna->peran === 'mahasiswa' ? 'kk-form-kost' : 'card card-body shadow-sm' }}">
                @csrf
                @method('PUT')

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom">
                    @if ($pengguna->foto_profil)
                        <img src="{{ asset('storage/'.$pengguna->foto_profil) }}" alt="Foto profil {{ $pengguna->nama_pengguna }}" class="kk-avatar" style="width:64px;height:64px;">
                    @else
                        <span class="kk-avatar fs-4" style="width:64px;height:64px;" aria-hidden="true">{{ mb_strtoupper(mb_substr($pengguna->nama_pengguna, 0, 1)) }}</span>
                    @endif
                    <div>
                        <div class="fw-bold fs-5">{{ $pengguna->nama_pengguna }}</div>
                        <div class="small text-body-secondary">{{ $pengguna->email }} · Peran: {{ ucfirst($pengguna->peran) }}</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama_pengguna" class="form-label fw-semibold">Nama Lengkap (Nama Asli)</label>
                        <input id="nama_pengguna" name="nama_pengguna" type="text" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}" minlength="3" maxlength="100" autocomplete="name" required>
                        <div class="form-text">Gunakan nama asli sesuai kartu identitas (hanya huruf dan spasi).</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="nomor_telepon" class="form-label fw-semibold">Nomor HP / Telepon</label>
                        <input id="nomor_telepon" name="nomor_telepon" type="tel" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" value="{{ old('nomor_telepon', $pengguna->nomor_telepon) }}" maxlength="20" placeholder="081234567890" autocomplete="tel" required>
                        <div class="form-text">Contoh: 081234567890 atau +6281234567890.</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email_tampil" class="form-label fw-semibold">Email</label>
                        <input id="email_tampil" type="email" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" value="{{ $pengguna->email }}" disabled readonly>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="foto_profil" class="form-label fw-semibold">Foto Profil (opsional)</label>
                        <input id="foto_profil" name="foto_profil" type="file" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                    </div>

                    <div class="col-12 pt-2 border-top mt-3">
                        <h2 class="h6 mb-1">Ubah Kata Sandi (Opsional)</h2>
                        <p class="small text-body-secondary mb-2">Kosongkan jika tidak ingin mengganti kata sandi.</p>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" minlength="5" autocomplete="new-password">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control {{ $pengguna->peran === 'mahasiswa' ? 'kk-field' : '' }}" minlength="5" autocomplete="new-password">
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn {{ $pengguna->peran === 'mahasiswa' ? 'btn-kk' : 'btn-primary' }}">Simpan Perubahan</button>
                        <a href="{{ $pengguna->peran === 'mahasiswa' ? url('/') : url('/'.$pengguna->peran) }}" class="btn {{ $pengguna->peran === 'mahasiswa' ? 'btn-kk-ghost' : 'btn-outline-secondary' }}">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
