<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<p class="text-muted">Acara: <strong><?= esc($acara['kode_acara']) ?> &ndash; <?= esc($acara['nama_acara']) ?></strong> (kapasitas lokasi <?= (int) $acara['kapasitas'] ?>, kuota terpakai <?= (int) $acara['total_kuota'] ?>)</p>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form action="<?= esc($aksi, 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama_tiket">Nama tiket</label>
            <input type="text" class="form-control" id="nama_tiket" name="nama_tiket" maxlength="60" placeholder="Umum / Pelajar / VIP" value="<?= esc(old('nama_tiket', $row['nama_tiket'] ?? '')) ?>" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="harga">Harga (Rp, isi 0 untuk gratis)</label>
                <input type="number" class="form-control" id="harga" name="harga" min="0" step="1" value="<?= esc(old('harga', isset($row['harga']) ? (int) $row['harga'] : '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="kuota">Kuota</label>
                <input type="number" class="form-control" id="kuota" name="kuota" min="1" value="<?= esc(old('kuota', $row['kuota'] ?? '')) ?>" required>
                <?php if (! empty($row)): ?><div class="form-text">Sudah terjual <?= (int) $row['terjual'] ?>; kuota tidak boleh lebih kecil.</div><?php endif; ?>
            </div>
        </div>
        <button class="btn btn-fds" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= site_url('acara/detail/' . $acara['id']) ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
