<article class="card kartu-kost kk-card h-100 position-relative">
    @if ($fotoUrl)
        <img src="{{ $fotoUrl }}" class="card-img-top kartu-kost-foto" alt="Foto kost {{ $nama }}" width="640" height="400" loading="lazy">
    @else
        <div class="kartu-kost-kosong">Foto belum tersedia</div>
    @endif
    <div class="card-body">
        <h3 class="h6 card-title text-break">{{ $nama }}</h3>
        @if ($status === 'nonaktif')
            @include('components.badge-status', ['status' => $status])
        @endif
        <p class="kk-muted small text-break mb-1">{{ $alamat }}</p>
        <p class="fw-bold mb-0">{{ $harga }}</p>
    </div>
    @if ($url)
        <div class="card-footer bg-transparent border-0 pb-3">
            <a href="{{ $url }}" class="btn btn-kk-ghost stretched-link">Lihat Detail</a>
        </div>
    @endif
</article>
