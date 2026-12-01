@if ($status === 'menunggu')
    <span class="badge text-bg-warning">Menunggu</span>
@endif
@if ($status === 'terverifikasi')
    <span class="badge text-bg-success">Terverifikasi</span>
@endif
@if ($status === 'ditolak')
    <span class="badge text-bg-danger">Ditolak</span>
@endif
@if ($status === 'nonaktif')
    <span class="badge text-bg-secondary">Nonaktif</span>
@endif
@if ($status === 'disetujui')
    <span class="badge text-bg-success">Disetujui</span>
@endif
@if ($status === 'menunggu_respon')
    <span class="badge text-bg-warning">Menunggu respons</span>
@endif
@if ($status === 'menunggu_pembayaran')
    <span class="badge text-bg-warning">Menunggu pembayaran</span>
@endif
@if ($status === 'menunggu_validasi')
    <span class="badge text-bg-warning">Menunggu validasi</span>
@endif
@if ($status === 'dibayar')
    <span class="badge text-bg-success">Dibayar</span>
@endif
@if (! in_array($status, ['menunggu', 'terverifikasi', 'ditolak', 'nonaktif', 'disetujui', 'menunggu_respon', 'menunggu_pembayaran', 'menunggu_validasi', 'dibayar'], true))
    <span class="badge text-bg-secondary">Status tidak dikenal</span>
@endif
