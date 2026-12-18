<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Loket Tiket<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between mb-3">
    <p class="text-muted mb-0">Riwayat pemesanan tiket. Pemesanan yang sudah tersimpan tidak dapat diubah atau dihapus.</p>
    <a href="<?= site_url('pemesanan/create') ?>" class="btn btn-fds"><i class="bi bi-plus-lg"></i> Pemesanan Baru</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Waktu</th><th>Pengunjung</th><th class="text-end">Tiket</th><th class="text-end">Total</th><th>Metode</th><th>Petugas</th><th style="width:110px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $p): ?>
        <tr>
            <td class="fw-semibold"><?= esc($p['kode_pesanan']) ?></td>
            <td><?= waktu_indo($p['created_at']) ?></td>
            <td><?= esc($p['nama_pengunjung']) ?><div class="small text-muted"><?= esc($p['no_hp']) ?></div></td>
            <td class="text-end"><?= (int) $p['jumlah_tiket'] ?></td>
            <td class="text-end"><?= (float) $p['total'] == 0 ? 'Gratis' : rupiah($p['total']) ?></td>
            <td><span class="badge text-bg-secondary"><?= esc(strtoupper($p['metode'])) ?></span></td>
            <td><?= esc($p['petugas']) ?></td>
            <td><a href="<?= site_url('pemesanan/tiket/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-ticket-detailed"></i> Tiket</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $daftar): ?><tr><td colspan="8" class="text-center text-muted py-3">Belum ada pemesanan.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
