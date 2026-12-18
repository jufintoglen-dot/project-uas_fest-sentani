<?= $this->extend('layout/publik') ?>
<?= $this->section('judul') ?>Beranda<?= $this->endSection() ?>
<?= $this->section('hero') ?>
<section class="hero py-5">
    <div class="container py-3">
        <span class="badge badge-tgl mb-2">Danau Sentani, Kabupaten Jayapura, Papua</span>
        <h1 class="display-5 fw-bold">Festival Danau Sentani</h1>
        <p class="lead col-lg-7">Pesta budaya tahunan masyarakat Sentani di tepi danau: tari isosolo di atas perahu, lomba perahu, musik daerah, pameran lukisan kulit kayu, dan kuliner khas Papua.</p>
        <a href="<?= site_url('agenda') ?>" class="btn btn-accent btn-lg me-2"><i class="bi bi-calendar-event"></i> Lihat Agenda</a>
        <a href="<?= site_url('cek-tiket') ?>" class="btn btn-outline-light btn-lg"><i class="bi bi-ticket-perforated"></i> Cek Tiket</a>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h2 class="h4 mb-3">Acara terdekat <small class="text-muted fs-6">(<?= (int) $jumlah ?> acara dibuka)</small></h2>
<div class="row g-3">
<?php foreach ($unggulan as $a): ?>
    <div class="col-md-6 col-lg-3">
        <div class="card kartu-acara h-100"><div class="card-body d-flex flex-column">
            <span class="badge text-bg-info align-self-start mb-2"><?= esc($a['nama_kategori']) ?></span>
            <h3 class="h6"><?= esc($a['nama_acara']) ?></h3>
            <div class="small text-muted mb-2"><i class="bi bi-calendar-event me-1"></i><?= tanggal_indo($a['tanggal']) ?>, <?= jam($a['jam_mulai']) ?> WIT<br><i class="bi bi-geo-alt me-1"></i><?= esc($a['nama_lokasi']) ?></div>
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <strong class="text-fds"><?= (float) ($a['harga_terendah'] ?? 0) == 0 ? 'Gratis' : 'Mulai ' . rupiah($a['harga_terendah']) ?></strong>
                <a class="btn btn-sm btn-fds" href="<?= site_url('agenda/' . $a['id']) ?>">Detail</a>
            </div>
        </div></div>
    </div>
<?php endforeach; ?>
<?php if (! $unggulan): ?><div class="col-12 text-muted">Belum ada acara yang dibuka. Silakan kembali lagi nanti.</div><?php endif; ?>
</div>
<div class="alert alert-light border mt-4 mb-0 small">Pembelian tiket dilayani di loket festival oleh petugas. Setelah membeli, simpan kode tiket (TKT-XXXXXXXX) dan tunjukkan di pintu masuk pada hari acara.</div>
<?= $this->endSection() ?>
