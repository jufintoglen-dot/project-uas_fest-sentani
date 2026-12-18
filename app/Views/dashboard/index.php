<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<p class="text-muted">Selamat datang, <strong><?= esc(session('user.username')) ?></strong>. Berikut ringkasan Festival Danau Sentani per <?= tanggal_indo(date('Y-m-d'), true) ?>.</p>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="card kartu-ringkas shadow-sm"><div class="card-body">
        <div class="text-muted small">Acara dibuka</div><div class="angka"><?= $ringkas['acara_dibuka'] ?></div>
        <div class="small text-muted"><?= $ringkas['acara_draf'] ?> acara masih draf</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kartu-ringkas shadow-sm"><div class="card-body">
        <div class="text-muted small">Tiket terjual / kuota</div><div class="angka"><?= number_format($ringkas['terjual_total'], 0, ',', '.') ?> <small class="text-muted fs-6">/ <?= number_format($ringkas['kuota_total'], 0, ',', '.') ?></small></div>
        <div class="small text-muted">pada acara yang dibuka</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kartu-ringkas aksen shadow-sm"><div class="card-body">
        <div class="text-muted small">Omzet hari ini</div><div class="angka"><?= rupiah($ringkas['omzet_hari_ini']) ?></div>
        <div class="small text-muted"><?= $ringkas['pesanan_hari'] ?> pemesanan</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card kartu-ringkas aksen shadow-sm"><div class="card-body">
        <div class="text-muted small">Check-in hari ini</div><div class="angka"><?= $ringkas['checkin_hari'] ?></div>
        <div class="small text-muted"><?= $ringkas['lokasi'] ?> lokasi terdaftar</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-week me-1 text-fds"></i> Acara 7 hari ke depan</div>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Acara</th><th>Waktu</th><th>Lokasi</th><th class="text-end">Terjual</th></tr></thead>
            <tbody>
            <?php foreach ($mendatang as $a): ?>
                <tr>
                    <td><a href="<?= site_url('acara/detail/' . $a['id']) ?>" class="text-decoration-none"><?= esc($a['nama_acara']) ?></a><div class="small text-muted"><?= esc($a['kode_acara']) ?></div></td>
                    <td><?= tanggal_indo($a['tanggal']) ?><div class="small text-muted"><?= jam($a['jam_mulai']) ?> WIT</div></td>
                    <td><?= esc($a['nama_lokasi']) ?></td>
                    <td class="text-end"><?= (int) $a['terjual'] ?> / <?= (int) $a['kuota'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $mendatang): ?><tr><td colspan="4" class="text-center text-muted py-3">Tidak ada acara dibuka dalam 7 hari ke depan.</td></tr><?php endif; ?>
            </tbody></table></div></div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-exclamation-triangle me-1 text-warning"></i> Kuota hampir penuh (&ge; 80%)</div>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Tiket</th><th class="text-end">Terjual</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($hampirPenuh as $t): ?>
                <tr>
                    <td><?= esc($t['nama_acara']) ?><div class="small text-muted"><?= esc($t['kode_acara']) ?> &middot; <?= esc($t['nama_tiket']) ?></div></td>
                    <td class="text-end"><?= (int) $t['terjual'] ?> / <?= (int) $t['kuota'] ?></td>
                    <td><?= lencana_kuota((int) $t['kuota'], (int) $t['terjual']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $hampirPenuh): ?><tr><td colspan="3" class="text-center text-muted py-3">Belum ada kuota yang hampir penuh.</td></tr><?php endif; ?>
            </tbody></table></div></div>
    </div>
</div>
<?= $this->endSection() ?>
