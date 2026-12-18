<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Acara Festival<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="get" action="<?= site_url('acara') ?>" class="d-flex gap-2">
        <input type="text" name="q" class="form-control" placeholder="Cari nama atau kode acara" value="<?= esc($kata) ?>">
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            <?php foreach (['draf' => 'Draf', 'dibuka' => 'Dibuka', 'selesai' => 'Selesai'] as $v => $l): ?>
                <option value="<?= $v ?>" <?= $status === $v ? 'selected' : '' ?>><?= $l ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </form>
    <a href="<?= site_url('acara/create') ?>" class="btn btn-fds"><i class="bi bi-plus-lg"></i> Tambah Acara</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Acara</th><th>Jadwal</th><th>Lokasi</th><th class="text-end">Terjual/Kuota</th><th>Status</th><th style="width:200px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $a): ?>
        <tr>
            <td><?= esc($a['kode_acara']) ?></td>
            <td class="fw-semibold"><a class="text-decoration-none" href="<?= site_url('acara/detail/' . $a['id']) ?>"><?= esc($a['nama_acara']) ?></a><div class="small text-muted fw-normal"><?= esc($a['nama_kategori']) ?></div></td>
            <td><?= tanggal_indo($a['tanggal']) ?><div class="small text-muted"><?= jam($a['jam_mulai']) ?>&ndash;<?= jam($a['jam_selesai']) ?> WIT</div></td>
            <td><?= esc($a['nama_lokasi']) ?></td>
            <td class="text-end"><?= (int) $a['total_terjual'] ?> / <?= (int) $a['total_kuota'] ?></td>
            <td><?= lencana_status_acara($a['status']) ?></td>
            <td>
                <a href="<?= site_url('acara/edit/' . $a['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                <?= tombol_hapus(site_url('acara/delete/' . $a['id']), 'Hapus acara ini beserta jenis tiketnya?') ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $daftar): ?><tr><td colspan="7" class="text-center text-muted py-3">Tidak ada acara yang cocok.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
