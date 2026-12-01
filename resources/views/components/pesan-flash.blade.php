@if (session('sukses'))
    <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="alert alert-danger" role="alert">{{ session('gagal') }}</div>
@endif
