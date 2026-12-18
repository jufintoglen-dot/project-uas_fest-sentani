<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Kategori Acara<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between mb-3">
    <p class="text-muted mb-0">Pengelompokan acara festival, misalnya tari adat, musik, dan lomba perahu.</p>
    <a href="<?= site_url('kategori/create') ?>" class="btn btn-fds"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th style="width:50px">No</th><th>Nama Kategori</th><th>Keterangan</th><th class="text-center">Jumlah Acara</th><th style="width:190px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="fw-semibold"><?= esc($k['nama_kategori']) ?></td>
            <td><?= esc($k['keterangan'] ?? '-') ?></td>
            <td class="text-center"><span class="badge text-bg-info"><?= (int) $k['jumlah_acara'] ?></span></td>
            <td>
                <a href="<?= site_url('kategori/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                <?= tombol_hapus(site_url('kategori/delete/' . $k['id']), 'Hapus kategori ini?') ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $daftar): ?><tr><td colspan="5" class="text-center text-muted py-3">Belum ada kategori.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
