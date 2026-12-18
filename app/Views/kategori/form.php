<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form action="<?= esc($aksi, 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama_kategori">Nama kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" maxlength="60" value="<?= esc(old('nama_kategori', $row['nama_kategori'] ?? '')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="keterangan">Keterangan (opsional)</label>
            <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="255" value="<?= esc(old('keterangan', $row['keterangan'] ?? '')) ?>">
        </div>
        <button class="btn btn-fds" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= site_url('kategori') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
