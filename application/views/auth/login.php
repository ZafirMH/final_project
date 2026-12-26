<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Kedai Kopi Senja</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
</head>
<body class="bg-gray-100">
  <div class="min-height-300 bg-primary position-absolute w-100"></div>
  <main class="main-content mt-0">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card shadow-lg border-0">
          <div class="card-header pb-0 text-center pt-4">
            <img src="<?= base_url('assets/img/logo-ct-dark.png'); ?>" alt="Logo" style="height: 36px;" class="mb-2">
            <h5 class="font-weight-bolder mb-1">Kedai Kopi Senja</h5>
            <p class="text-sm text-secondary mb-0">Sistem Pencatatan Stok Bahan Baku</p>
          </div>
          <div class="card-body pt-3">
            <?php if ($this->session->flashdata('error')): ?>
              <div class="alert alert-danger text-white text-sm py-2" role="alert">
                <?= $this->session->flashdata('error'); ?>
              </div>
            <?php endif; ?>
            <?= validation_errors('<div class="alert alert-danger text-white text-sm py-2">', '</div>'); ?>
            <form method="post" action="<?= base_url('auth'); ?>">
              <div class="mb-3">
                <label class="form-control-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="contoh: admin@mail.com" value="<?= set_value('email'); ?>" required autofocus>
              </div>
              <div class="mb-3">
                <label class="form-control-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
              </div>
              <div class="text-center">
                <button type="submit" class="btn bg-gradient-primary w-100 mt-2 mb-0">Masuk</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
  <script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/argon-dashboard.min.js'); ?>"></script>
</body>
</html>
