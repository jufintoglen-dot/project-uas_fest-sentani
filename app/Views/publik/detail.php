<?= $this->extend('layout/publik') ?>
<?= $this->section('judul') ?><?= esc($acara['nama_acara']) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<a href="<?= site_url('agenda') ?>" class="small text-decoration-none">&larr; Kembali ke agenda</a>
<div class="card shadow-sm mt-2 mb-3"><div class="card-body">
    <span class="badge text-bg-info"><?= esc($acara['nama_kategori']) ?></span> <?= lencana_status_acara($acara['status']) ?>
    <h1 class="h3 mt-2"><?= esc($acara['nama_acara']) ?></h1>
    <p class="mb-1"><i class="bi bi-calendar-event me-1 text-fds"></i><?= tanggal_indo($acara['tanggal'], true) ?>, <?= jam($acara['jam_mulai']) ?>&ndash;<?= jam($acara['jam_selesai']) ?> WIT</p>
    <p class="mb-2"><i class="bi bi-geo-alt me-1 text-fds"></i><?= esc($acara['nama_lokasi']) ?>, <?= esc($acara['kampung']) ?></p>
    <p class="mb-0"><?= esc($acara['deskripsi']) ?></p>
</div></div>
<h2 class="h5">Tiket</h2>
<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Jenis tiket</th><th class="text-end">Harga</th><th class="text-end">Sisa</th><th>Ketersediaan</th></tr></thead>
    <tbody>
    <?php foreach ($tiket as $t): ?>
        <tr><td class="fw-semibold"><?= esc($t['nama_tiket']) ?></td>
            <td class="text-end"><?= (float) $t['harga'] == 0 ? 'Gratis' : rupiah($t['harga']) ?></td>
            <td class="text-end"><?= (int) $t['kuota'] - (int) $t['terjual'] ?></td>
            <td><?= lencana_kuota((int) $t['kuota'], (int) $t['terjual']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (! $tiket): ?><tr><td colspan="4" class="text-center text-muted py-3">Informasi tiket belum tersedia.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<p class="small text-muted mt-2">Tiket dibeli di loket festival. Kode tiket dapat dicek pada halaman <a href="<?= site_url('cek-tiket') ?>">Cek Tiket</a>.</p>
<?= $this->endSection() ?>
