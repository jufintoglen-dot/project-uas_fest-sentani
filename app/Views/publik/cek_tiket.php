<?= $this->extend('layout/publik') ?>
<?= $this->section('judul') ?>Cek Tiket<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1 class="h3 mb-3">Cek Status Tiket</h1>
<div class="card shadow-sm" style="max-width:560px"><div class="card-body">
    <form action="<?= site_url('cek-tiket') ?>" method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="kode_tiket">Kode tiket</label>
        <div class="input-group">
            <input type="text" class="form-control text-uppercase" id="kode_tiket" name="kode_tiket" maxlength="30" placeholder="TKT-XXXXXXXX" value="<?= esc(old('kode_tiket', $kode ?? '')) ?>" required>
            <button class="btn btn-fds" type="submit"><i class="bi bi-search"></i> Cek</button>
        </div>
    </form>
    <?php if ($hasil === false): ?>
        <div class="alert alert-danger mt-3 mb-0">Kode tiket <strong><?= esc($kode) ?></strong> tidak ditemukan.</div>
    <?php elseif (is_array($hasil)): ?>
        <div class="alert alert-<?= $hasil['checkin_at'] ? 'secondary' : 'success' ?> mt-3 mb-0">
            <div class="fw-semibold"><?= $hasil['checkin_at'] ? 'Tiket sudah dipakai' : 'Tiket sah dan belum dipakai' ?></div>
            <div><?= esc($hasil['nama_acara']) ?> &middot; <?= esc($hasil['nama_tiket']) ?></div>
            <div class="small"><?= tanggal_indo($hasil['tanggal'], true) ?>, <?= jam($hasil['jam_mulai']) ?> WIT &middot; <?= esc($hasil['nama_lokasi']) ?></div>
            <?php if ($hasil['checkin_at']): ?><div class="small">Dipakai pada <?= waktu_indo($hasil['checkin_at']) ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
</div></div>
<?= $this->endSection() ?>
