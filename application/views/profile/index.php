<?php /** @var array $user */ ?>
<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger text-white text-sm"><?= $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-5 mb-4">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Biodata Pengguna</h6>
      </div>
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <div class="icon icon-shape bg-gradient-primary shadow text-center rounded-circle me-3">
            <i class="ni ni-single-02 text-lg opacity-10"></i>
          </div>
          <div>
            <h6 class="mb-0"><?= htmlspecialchars($user['name']); ?></h6>
            <span class="badge bg-gradient-info"><?= htmlspecialchars($user['role_name']); ?></span>
          </div>
        </div>
        <hr class="horizontal dark my-3">
        <p class="text-sm mb-2"><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
        <p class="text-sm mb-2"><strong>Peran (Role):</strong> <?= htmlspecialchars($user['role_name']); ?></p>
        <p class="text-sm mb-0">
          <strong>Status Akun:</strong>
          <span class="badge <?= $user['is_active'] ? 'bg-gradient-success' : 'bg-gradient-secondary'; ?>">
            <?= $user['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
          </span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Ubah Kata Sandi</h6>
      </div>
      <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>
        <form method="post" action="<?= base_url('profile/change_password'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Password Lama</label>
            <input type="password" name="old_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Password Baru (Minimal 6 karakter)</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <button type="submit" class="btn bg-gradient-primary btn-sm mb-0">Simpan Kata Sandi</button>
        </form>
      </div>
    </div>
  </div>
</div>
