<article class="card kartu-kost h-100">
    @if ($fotoUrl)
        <img src="{{ $fotoUrl }}" class="card-img-top kartu-kost-foto" alt="{{ $nama }}" width="640" height="400" loading="lazy">
    @else
        <div class="kartu-kost-kosong">Foto belum tersedia</div>
    @endif
    <div class="card-body">
        <h2 class="h5 card-title text-break">{{ $nama }}</h2>
        @if ($status === 'nonaktif')
            <p><span class="badge text-bg-secondary">Nonaktif</span></p>
        @endif
        <p class="card-text text-break">{{ $alamat }}</p>
        <p class="fw-semibold mb-0">{{ $harga }}</p>
    </div>
    @if ($url)
        <div class="card-footer bg-transparent border-0 pb-3"><a href="{{ $url }}">Lihat detail</a></div>
    @endif
</article>
