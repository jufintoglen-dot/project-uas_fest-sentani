<?= $this->extend('layout/publik') ?>
<?= $this->section('judul') ?>Agenda<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1 class="h3 mb-3">Agenda Festival</h1>
<form method="get" action="<?= site_url('agenda') ?>" class="d-flex gap-2 mb-3" style="max-width:420px">
    <select name="kategori" class="form-select">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= (string) $dipilih === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-fds" type="submit">Tampilkan</button>
</form>
<div class="row g-3">
<?php foreach ($acara as $a): ?>
    <div class="col-md-6">
        <div class="card kartu-acara h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="badge text-bg-info"><?= esc($a['nama_kategori']) ?></span><?= lencana_kuota((int) $a['total_kuota'], (int) $a['total_terjual']) ?></div>
            <h2 class="h5 mt-2"><?= esc($a['nama_acara']) ?></h2>
            <div class="small text-muted mb-2"><i class="bi bi-calendar-event me-1"></i><?= tanggal_indo($a['tanggal'], true) ?>, <?= jam($a['jam_mulai']) ?>&ndash;<?= jam($a['jam_selesai']) ?> WIT<br><i class="bi bi-geo-alt me-1"></i><?= esc($a['nama_lokasi']) ?>, <?= esc($a['kampung']) ?></div>
            <p class="mb-2"><?= esc(mb_strimwidth((string) $a['deskripsi'], 0, 120, '...')) ?></p>
            <a class="btn btn-sm btn-fds" href="<?= site_url('agenda/' . $a['id']) ?>">Lihat detail dan harga</a>
        </div></div>
    </div>
<?php endforeach; ?>
<?php if (! $acara): ?><div class="col-12 text-muted">Tidak ada acara pada kategori ini.</div><?php endif; ?>
</div>
<?= $this->endSection() ?>
