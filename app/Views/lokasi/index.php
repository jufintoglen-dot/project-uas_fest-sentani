<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Lokasi Festival<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between mb-3">
    <p class="text-muted mb-0">Titik pelaksanaan acara di sekitar Danau Sentani beserta kapasitas pengunjungnya.</p>
    <a href="<?= site_url('lokasi/create') ?>" class="btn btn-fds"><i class="bi bi-plus-lg"></i> Tambah Lokasi</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th style="width:50px">No</th><th>Lokasi</th><th>Kampung/Distrik</th><th class="text-end">Kapasitas</th><th class="text-center">Acara</th><th style="width:190px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $i => $l): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="fw-semibold"><?= esc($l['nama_lokasi']) ?><div class="small text-muted fw-normal"><?= esc($l['keterangan'] ?? '') ?></div></td>
            <td><?= esc($l['kampung']) ?></td>
            <td class="text-end"><?= number_format((int) $l['kapasitas'], 0, ',', '.') ?> orang</td>
            <td class="text-center"><span class="badge text-bg-info"><?= (int) $l['jumlah_acara'] ?></span></td>
            <td>
                <a href="<?= site_url('lokasi/edit/' . $l['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                <?= tombol_hapus(site_url('lokasi/delete/' . $l['id']), 'Hapus lokasi ini?') ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $daftar): ?><tr><td colspan="6" class="text-center text-muted py-3">Belum ada lokasi.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
