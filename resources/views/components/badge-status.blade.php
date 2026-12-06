@if ($status === 'menunggu')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu</span>
@elseif ($status === 'terverifikasi')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Terverifikasi</span>
@elseif ($status === 'ditolak')
    <span class="kk-badge kk-badge-bad"><span aria-hidden="true">×</span> Ditolak</span>
@elseif ($status === 'dibatalkan')
    <span class="kk-badge kk-badge-bad"><span aria-hidden="true">×</span> Dibatalkan</span>
@elseif ($status === 'nonaktif')
    <span class="kk-badge kk-badge-netral"><span aria-hidden="true">•</span> Nonaktif</span>
@elseif ($status === 'disetujui')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Disetujui</span>
@elseif ($status === 'menunggu_respon')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu respons pemilik</span>
@elseif ($status === 'menunggu_pembayaran')
    <span class="kk-badge kk-badge-info"><span aria-hidden="true">i</span> Menunggu pembayaran</span>
@elseif ($status === 'menunggu_validasi')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu validasi admin</span>
@elseif ($status === 'dibayar')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Dibayar</span>
@else
    <span class="kk-badge kk-badge-netral"><span aria-hidden="true">•</span> Status tidak dikenal</span>
@endif
