<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Pengaturan Pengguna<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="d-flex justify-content-between mb-3">
    <p class="text-muted mb-0">Akun dan peran: admin (semua fitur), panitia (acara, tiket, laporan), petugas (loket dan check-in).</p>
    <a href="<?= site_url('users/create') ?>" class="btn btn-fds"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>No</th><th>Username</th><th>Email</th><th>Peran</th><th style="width:190px">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $i => $u): $sendiri = (int) $u['id'] === (int) session('user.id'); ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="fw-semibold"><?= esc($u['username']) ?> <?= $sendiri ? '<span class="badge text-bg-info">Anda</span>' : '' ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><span class="badge text-bg-secondary"><?= esc(ucfirst($u['role'])) ?></span></td>
            <td>
                <a href="<?= site_url('users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                <?php if (! $sendiri): ?><?= tombol_hapus(site_url('users/delete/' . $u['id']), 'Hapus akun ini?') ?><?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>
