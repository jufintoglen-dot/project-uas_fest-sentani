<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Detail Acara<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <div class="text-muted small"><?= esc($acara['kode_acara']) ?> &middot; <?= esc($acara['nama_kategori']) ?></div>
            <h2 class="h4 mb-1"><?= esc($acara['nama_acara']) ?> <?= lencana_status_acara($acara['status']) ?></h2>
            <p class="mb-1"><i class="bi bi-calendar-event me-1 text-fds"></i><?= tanggal_indo($acara['tanggal'], true) ?>, <?= jam($acara['jam_mulai']) ?>&ndash;<?= jam($acara['jam_selesai']) ?> WIT</p>
            <p class="mb-1"><i class="bi bi-geo-alt me-1 text-fds"></i><?= esc($acara['nama_lokasi']) ?>, <?= esc($acara['kampung']) ?> (kapasitas <?= number_format((int) $acara['kapasitas'], 0, ',', '.') ?>)</p>
            <?php if ($acara['deskripsi']): ?><p class="text-muted mb-0"><?= esc($acara['deskripsi']) ?></p><?php endif; ?>
        </div>
        <div><a href="<?= site_url('acara/edit/' . $acara['id']) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Ubah acara</a>
             <a href="<?= site_url('acara') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a></div>
    </div>
</div></div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="h5 mb-0">Jenis tiket <small class="text-muted">(total kuota <?= (int) $acara['total_kuota'] ?> dari kapasitas <?= (int) $acara['kapasitas'] ?>)</small></h3>
    <a href="<?= site_url('tiket/create/' . $acara['id']) ?>" class="btn btn-fds btn-sm"><i class="bi bi-plus-lg"></i> Tambah Jenis Tiket</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Nama Tiket</th><th class="text-end">Harga</th><th class="text-end">Kuota</th><th class="text-end">Terjual</th><th class="text-end">Sisa</th><th>Status</th><th style="width:190px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($tiket as $t): ?>
        <tr>
            <td class="fw-semibold"><?= esc($t['nama_tiket']) ?></td>
            <td class="text-end"><?= (float) $t['harga'] == 0 ? '<span class="badge text-bg-success">Gratis</span>' : rupiah($t['harga']) ?></td>
            <td class="text-end"><?= (int) $t['kuota'] ?></td>
            <td class="text-end"><?= (int) $t['terjual'] ?></td>
            <td class="text-end"><?= (int) $t['kuota'] - (int) $t['terjual'] ?></td>
            <td><?= lencana_kuota((int) $t['kuota'], (int) $t['terjual']) ?></td>
            <td>
                <a href="<?= site_url('tiket/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                <?= tombol_hapus(site_url('tiket/delete/' . $t['id']), 'Hapus jenis tiket ini?') ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $tiket): ?><tr><td colspan="7" class="text-center text-muted py-3">Belum ada jenis tiket. Tambahkan minimal satu agar acara dapat dibuka.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
