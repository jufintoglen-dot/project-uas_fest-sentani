<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form action="<?= esc($aksi, 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama_lokasi">Nama lokasi</label>
            <input type="text" class="form-control" id="nama_lokasi" name="nama_lokasi" maxlength="100" value="<?= esc(old('nama_lokasi', $row['nama_lokasi'] ?? '')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="kampung">Kampung/distrik</label>
            <input type="text" class="form-control" id="kampung" name="kampung" maxlength="100" value="<?= esc(old('kampung', $row['kampung'] ?? '')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="kapasitas">Kapasitas (orang)</label>
            <input type="number" class="form-control" id="kapasitas" name="kapasitas" min="1" value="<?= esc(old('kapasitas', $row['kapasitas'] ?? '')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="keterangan">Keterangan (opsional)</label>
            <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="255" value="<?= esc(old('keterangan', $row['keterangan'] ?? '')) ?>">
        </div>
        <button class="btn btn-fds" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= site_url('lokasi') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
