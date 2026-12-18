<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Tiket Pemesanan<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between mb-3 no-print">
    <a href="<?= site_url('pemesanan') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Riwayat</a>
    <div>
        <a href="<?= site_url('pemesanan/create') ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> Pemesanan baru</a>
        <button class="btn btn-fds" onclick="window.print()"><i class="bi bi-printer"></i> Cetak tiket</button>
    </div>
</div>

<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <div class="text-muted small">Kode pemesanan</div><div class="fs-5 fw-bold"><?= esc($pesan['kode_pesanan']) ?></div>
            <div class="mt-2"><?= esc($pesan['nama_pengunjung']) ?> &middot; <?= esc($pesan['no_hp']) ?></div>
            <div class="small text-muted"><?= esc($pesan['asal_daerah'] ?? '-') ?> &middot; dicatat <?= esc($pesan['petugas']) ?>, <?= waktu_indo($pesan['created_at']) ?></div>
        </div>
        <div class="col-md-6">
            <table class="table table-sm mb-0">
                <?php foreach ($detail as $d): ?>
                    <tr><td><?= esc($d['kode_acara']) ?> <?= esc($d['nama_tiket']) ?> &times; <?= (int) $d['jumlah'] ?></td><td class="text-end"><?= rupiah($d['subtotal']) ?></td></tr>
                <?php endforeach; ?>
                <tr class="fw-bold"><td>Total</td><td class="text-end"><?= rupiah($pesan['total']) ?></td></tr>
                <tr><td>Bayar (<?= esc(strtoupper($pesan['metode'])) ?>)</td><td class="text-end"><?= rupiah($pesan['jumlah_bayar']) ?></td></tr>
                <tr><td>Kembalian</td><td class="text-end"><?= rupiah($pesan['kembalian']) ?></td></tr>
            </table>
        </div>
    </div>
</div></div>

<div class="row g-3">
<?php foreach ($tiket as $t): ?>
    <div class="col-md-6">
        <div class="tiket-cetak p-3 h-100">
            <div class="d-flex justify-content-between"><strong class="text-fds"><i class="bi bi-water"></i> Festival Danau Sentani</strong>
                <span class="badge text-bg-<?= $t['checkin_at'] ? 'dark' : 'success' ?>"><?= $t['checkin_at'] ? 'Sudah dipakai' : 'Belum dipakai' ?></span></div>
            <div class="fs-5 fw-semibold mt-2"><?= esc($t['nama_acara']) ?></div>
            <div class="small text-muted"><?= tanggal_indo($t['tanggal'], true) ?>, <?= jam($t['jam_mulai']) ?> WIT &middot; <?= esc($t['nama_lokasi']) ?></div>
            <div class="mt-2">Jenis: <strong><?= esc($t['nama_tiket']) ?></strong> &middot; a.n. <?= esc($t['nama_pengunjung']) ?></div>
            <div class="kode mt-2"><?= esc($t['kode_tiket']) ?></div>
            <div class="small text-muted">Tunjukkan kode ini kepada petugas di pintu masuk.</div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?= $this->endSection() ?>
