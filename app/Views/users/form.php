<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form action="<?= esc($aksi, 'attr') ?>" method="post" autocomplete="off">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" maxlength="50" value="<?= esc(old('username', $row['username'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" maxlength="100" value="<?= esc(old('email', $row['email'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password <?= ! empty($row) ? '<small class="text-muted">(kosongkan bila tidak diganti)</small>' : '' ?></label>
            <input type="password" class="form-control" id="password" name="password" minlength="6" <?= empty($row) ? 'required' : '' ?>></div>
        <div class="mb-3"><label class="form-label" for="role">Peran</label>
            <select class="form-select" id="role" name="role" required>
                <?php foreach (['admin' => 'Admin', 'panitia' => 'Panitia', 'petugas' => 'Petugas loket'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= old('role', $row['role'] ?? 'petugas') === $v ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select></div>
        <button class="btn btn-fds" type="submit"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
<?= $this->endSection() ?>
