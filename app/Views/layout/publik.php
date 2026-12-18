<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('judul') ?> | Festival Danau Sentani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <?= view('layout/_gaya') ?>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark" style="background: var(--fds-dark);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-water me-1"></i> Festival Danau Sentani</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPublik"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menuPublik">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('agenda') ?>">Agenda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('cek-tiket') ?>">Cek Tiket</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right"></i> Masuk Panitia</a></li>
            </ul>
        </div>
    </div>
</nav>
<?= $this->renderSection('hero') ?>
<div class="container py-4">
    <?= view('layout/_alert') ?>
    <?= $this->renderSection('isi') ?>
</div>
<footer class="foot text-center py-4">Sentani Fest &middot; Sistem Informasi Festival Danau Sentani, Kabupaten Jayapura, Papua<br>Data acara pada aplikasi ini adalah data contoh untuk keperluan tugas.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
