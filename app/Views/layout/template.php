<?php
$user = session('user');
$role = $user['role'] ?? '';
$menu = [
    ['dashboard', 'bi-speedometer2', 'Dashboard', ['admin', 'panitia', 'petugas']],
    ['pemesanan', 'bi-ticket-perforated', 'Loket Tiket', ['admin', 'petugas']],
    ['checkin', 'bi-qr-code-scan', 'Check-in', ['admin', 'petugas']],
    ['acara', 'bi-calendar-event', 'Acara', ['admin', 'panitia']],
    ['kategori', 'bi-tags', 'Kategori', ['admin', 'panitia']],
    ['lokasi', 'bi-geo-alt', 'Lokasi', ['admin', 'panitia']],
    ['laporan', 'bi-file-earmark-bar-graph', 'Laporan', ['admin', 'panitia']],
    ['users', 'bi-people', 'Pengguna', ['admin']],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('judul') ?> | Sentani Fest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <?= view('layout/_gaya') ?>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 sidebar p-3 no-print">
            <a href="<?= site_url('/') ?>" class="brand d-flex align-items-center text-decoration-none mb-3 fs-5">
                <i class="bi bi-water me-2 fs-3"></i> Sentani Fest
            </a>
            <ul class="nav flex-column">
                <?php foreach ($menu as [$segmen, $ikon, $label, $boleh]): ?>
                    <?php if (in_array($role, $boleh, true)): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= menu_aktif($segmen) ?>" href="<?= site_url($segmen) ?>"><i class="bi <?= $ikon ?> me-2"></i><?= $label ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>
        <main class="col-md-9 col-lg-10 p-0">
            <div class="topbar d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-2">
                <h1 class="h5 mb-0 text-fds"><?= $this->renderSection('judul') ?></h1>
                <div class="d-flex align-items-center gap-2">
                    <span class="small text-muted"><i class="bi bi-person-circle me-1"></i><?= esc($user['username'] ?? '') ?>
                        <span class="badge text-bg-secondary"><?= esc(ucfirst($role)) ?></span></span>
                    <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> Log-out</a>
                </div>
            </div>
            <div class="area-isi p-4">
                <?= view('layout/_alert') ?>
                <?= $this->renderSection('isi') ?>
            </div>
            <footer class="foot text-center py-3 no-print">Sentani Fest &middot; Sistem Informasi Festival Danau Sentani &middot; Pemrograman Web II</footer>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('skrip') ?>
</body>
</html>
