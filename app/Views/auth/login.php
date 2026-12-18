<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sentani Fest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <?= view('layout/_gaya') ?>
</head>
<body class="hero d-flex align-items-center" style="min-height:100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center text-white mb-3">
                <i class="bi bi-water" style="font-size:3rem;"></i>
                <h1 class="h3 fw-bold mb-0">Sentani Fest</h1>
                <p class="mb-0">Sistem Informasi Festival Danau Sentani</p>
            </div>
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Masuk ke panel panitia</h2>
                    <?= view('layout/_alert') ?>
                    <form action="<?= site_url('login/process') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label" for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autofocus required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-fds w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
                    </form>
                    <p class="small text-center mt-3 mb-0"><a href="<?= site_url('/') ?>">&larr; Kembali ke beranda festival</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
