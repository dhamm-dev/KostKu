@if (session('sukses'))
    <div class="alert kk-flash kk-badge-ok alert-dismissible fade show" role="status">
        <span>{{ session('sukses') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
    </div>
@endif
@if (session('gagal'))
    <div class="alert kk-flash kk-badge-bad alert-dismissible fade show" role="alert">
        <span>{{ session('gagal') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
    </div>
@endif
