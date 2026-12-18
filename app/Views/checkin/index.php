<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Check-in Pengunjung<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6 text-muted">Masukkan atau pindai kode tiket</h2>
            <form action="<?= site_url('checkin/proses') ?>" method="post">
                <?= csrf_field() ?>
                <input type="text" name="kode_tiket" class="form-control form-control-lg text-uppercase mb-3" placeholder="TKT-XXXXXXXX" maxlength="30" value="<?= esc(old('kode_tiket')) ?>" autofocus required>
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-qr-code-scan"></i> Check-in</button>
            </form>
            <hr>
            <div class="d-flex justify-content-between"><span class="text-muted">Check-in hari ini</span><strong class="fs-5"><?= (int) $hari_ini ?></strong></div>
            <div class="form-text">Tiket hanya sah pada tanggal acara dan hanya dapat dipakai satu kali.</div>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Check-in terbaru</div>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Waktu</th><th>Kode</th><th>Pengunjung</th><th>Acara</th><th>Petugas</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $t): ?>
                <tr><td><?= date('d/m H:i', strtotime($t['checkin_at'])) ?></td><td><?= esc($t['kode_tiket']) ?></td><td><?= esc($t['nama_pengunjung']) ?></td><td><?= esc($t['kode_acara']) ?> <?= esc($t['nama_tiket']) ?></td><td><?= esc($t['petugas']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (! $terbaru): ?><tr><td colspan="5" class="text-center text-muted py-3">Belum ada check-in.</td></tr><?php endif; ?>
            </tbody></table></div></div>
    </div>
</div>
<?= $this->endSection() ?>
