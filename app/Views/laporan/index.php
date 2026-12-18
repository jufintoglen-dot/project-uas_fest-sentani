<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Laporan<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="row g-3 mb-3">
    <div class="col-lg-7"><div class="card shadow-sm h-100"><div class="card-body">
        <h2 class="h6"><i class="bi bi-cash-coin text-fds me-1"></i> Laporan penjualan tiket (CSV untuk Excel)</h2>
        <p class="small text-muted">Memuat tiap pemesanan beserta rincian tiket dan total pendapatan pada periode berjalan.</p>
        <?php foreach ($periode as $kode => $label): ?>
            <a class="btn btn-outline-primary btn-sm mb-1" href="<?= site_url('laporan/penjualan?tipe=' . $kode) ?>"><i class="bi bi-download"></i> <?= esc($label) ?></a>
        <?php endforeach; ?>
    </div></div></div>
    <div class="col-lg-5"><div class="card shadow-sm h-100"><div class="card-body">
        <h2 class="h6"><i class="bi bi-calendar-check text-fds me-1"></i> Rekap acara</h2>
        <p class="small text-muted">Kuota, tiket terjual, check-in, dan pendapatan setiap acara.</p>
        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('laporan/acara') ?>"><i class="bi bi-download"></i> Unduh rekap acara</a>
    </div></div></div>
</div>
<div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Rekap acara saat ini</div>
<div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Acara</th><th>Tanggal</th><th>Status</th><th class="text-end">Kuota</th><th class="text-end">Terjual</th><th class="text-end">Check-in</th><th class="text-end">Pendapatan</th></tr></thead>
    <tbody>
    <?php $tk = $tt = $tc = $tp = 0; foreach ($rekap as $r): $tk += $r['kuota']; $tt += $r['terjual']; $tc += $r['checkin']; $tp += $r['pendapatan']; ?>
        <tr><td><?= esc($r['kode_acara']) ?></td><td><?= esc($r['nama_acara']) ?></td><td><?= tanggal_indo($r['tanggal']) ?></td><td><?= lencana_status_acara($r['status']) ?></td>
            <td class="text-end"><?= (int) $r['kuota'] ?></td><td class="text-end"><?= (int) $r['terjual'] ?></td><td class="text-end"><?= (int) $r['checkin'] ?></td><td class="text-end"><?= rupiah($r['pendapatan']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot class="table-light fw-bold"><tr><td colspan="4">Jumlah</td><td class="text-end"><?= $tk ?></td><td class="text-end"><?= $tt ?></td><td class="text-end"><?= $tc ?></td><td class="text-end"><?= rupiah($tp) ?></td></tr></tfoot>
</table></div></div>
<?= $this->endSection() ?>
