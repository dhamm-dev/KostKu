<article class="card kartu-kost kk-card h-100 position-relative">
    <img src="{{ $kost->foto_kartu }}" class="card-img-top kartu-kost-foto" alt="Foto kost {{ $kost->nama_kost }}" width="640" height="480" loading="lazy">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
            <h3 class="h6 card-title text-break mb-0">{{ $kost->nama_kost }}</h3>
            <span class="kk-badge kk-badge-netral">{{ ucfirst($kost->kategori) }}</span>
        </div>
        @if ($kost->status_kost === 'nonaktif')
            @include('components.badge-status', ['status' => $kost->status_kost])
        @endif
        <p class="kk-muted small text-truncate mb-1">{{ $kost->alamat }}</p>
        <p class="small mb-1">Jarak: {{ $kost->jarak_kartu }} dari kampus</p>
        @if ($kost->kamar_tersedia > 0)
            <p class="small mb-2">Tersedia {{ $kost->kamar_tersedia }} kamar</p>
        @else
            <p class="small mb-2"><span class="kk-badge kk-badge-bad"><span aria-hidden="true">!</span> Penuh</span></p>
        @endif
        <p class="fw-bold mb-0">Rp {{ number_format((float) $kost->harga_bulanan, 2, ',', '.') }} <small class="fw-normal">/ bulan</small></p>
    </div>
    <div class="card-footer bg-transparent border-0 pb-3"><a href="{{ $url }}" class="btn btn-kk-ghost stretched-link">Lihat Detail</a></div>
</article>
