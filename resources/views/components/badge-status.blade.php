@if ($status === 'menunggu')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu</span>
@endif
@if ($status === 'terverifikasi')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Terverifikasi</span>
@endif
@if ($status === 'ditolak')
    <span class="kk-badge kk-badge-bad"><span aria-hidden="true">×</span> Ditolak</span>
@endif
@if ($status === 'nonaktif')
    <span class="kk-badge kk-badge-netral"><span aria-hidden="true">•</span> Nonaktif</span>
@endif
@if ($status === 'disetujui')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Disetujui</span>
@endif
@if ($status === 'menunggu_respon')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu respons pemilik</span>
@endif
@if ($status === 'menunggu_pembayaran')
    <span class="kk-badge kk-badge-info"><span aria-hidden="true">i</span> Menunggu pembayaran</span>
@endif
@if ($status === 'menunggu_validasi')
    <span class="kk-badge kk-badge-warn"><span aria-hidden="true">!</span> Menunggu validasi admin</span>
@endif
@if ($status === 'dibayar')
    <span class="kk-badge kk-badge-ok"><span aria-hidden="true">✓</span> Dibayar</span>
@endif
@if (! in_array($status, ['menunggu', 'terverifikasi', 'ditolak', 'nonaktif', 'disetujui', 'menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi', 'dibayar'], true))
    <span class="kk-badge kk-badge-netral"><span aria-hidden="true">•</span> Status tidak dikenal</span>
@endif
