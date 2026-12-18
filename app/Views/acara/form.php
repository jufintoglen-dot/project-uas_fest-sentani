<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="card shadow-sm" style="max-width:820px"><div class="card-body">
    <form action="<?= esc($aksi, 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="kode_acara">Kode acara</label>
                <input type="text" class="form-control text-uppercase" id="kode_acara" name="kode_acara" maxlength="30" placeholder="FDS-010" value="<?= esc(old('kode_acara', $row['kode_acara'] ?? '')) ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="nama_acara">Nama acara</label>
                <input type="text" class="form-control" id="nama_acara" name="nama_acara" maxlength="150" value="<?= esc(old('nama_acara', $row['nama_acara'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="kategori_id">Kategori</label>
                <select class="form-select" id="kategori_id" name="kategori_id" required>
                    <option value="">-- pilih kategori --</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (string) old('kategori_id', $row['kategori_id'] ?? '') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="lokasi_id">Lokasi</label>
                <select class="form-select" id="lokasi_id" name="lokasi_id" required>
                    <option value="">-- pilih lokasi --</option>
                    <?php foreach ($lokasi as $l): ?>
                        <option value="<?= $l['id'] ?>" <?= (string) old('lokasi_id', $row['lokasi_id'] ?? '') === (string) $l['id'] ? 'selected' : '' ?>><?= esc($l['nama_lokasi']) ?> (kapasitas <?= (int) $l['kapasitas'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="tanggal">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= esc(old('tanggal', $row['tanggal'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="jam_mulai">Jam mulai (WIT)</label>
                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="<?= esc(old('jam_mulai', isset($row['jam_mulai']) ? jam($row['jam_mulai']) : '')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="jam_selesai">Jam selesai (WIT)</label>
                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="<?= esc(old('jam_selesai', isset($row['jam_selesai']) ? jam($row['jam_selesai']) : '')) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="deskripsi">Deskripsi (opsional)</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="2000"><?= esc(old('deskripsi', $row['deskripsi'] ?? '')) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <?php foreach (['draf' => 'Draf', 'dibuka' => 'Dibuka (tiket dijual)', 'selesai' => 'Selesai'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= old('status', $row['status'] ?? 'draf') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Acara baru disimpan sebagai draf; buka setelah jenis tiket dibuat.</div>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-fds" type="submit"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= site_url('acara') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
