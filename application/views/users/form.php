<?php /** @var string $title @var array|null $user @var array $roles */ ?>
<div class="card shadow-sm col-md-8">
  <div class="card-header pb-0">
    <h6><?= $title; ?></h6>
  </div>
  <div class="card-body">
    <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>

    <form method="post" action="<?= base_url($user ? 'users/update/' . $user['id'] : 'users/store'); ?>">
      <div class="mb-3">
        <label class="form-control-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="<?= set_value('name', isset($user['name']) ? $user['name'] : ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= set_value('email', isset($user['email']) ? $user['email'] : ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Password <?= $user ? '(Kosongkan jika tidak diubah)' : '(Minimal 6 karakter)'; ?></label>
        <input type="password" name="password" class="form-control" <?= $user ? '' : 'required'; ?>>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Role Akses (RBAC)</label>
        <select name="role_id" class="form-control" required>
          <?php $selected_role = set_value('role_id', isset($user['role_id']) ? $user['role_id'] : ''); ?>
          <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id']; ?>" <?= ($selected_role == $r['id']) ? 'selected' : ''; ?>>
              <?= htmlspecialchars($r['role_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Status Akun</label>
        <?php $selected_active = set_value('is_active', isset($user['is_active']) ? $user['is_active'] : 1); ?>
        <select name="is_active" class="form-control">
          <option value="1" <?= ($selected_active == 1) ? 'selected' : ''; ?>>Aktif</option>
          <option value="0" <?= ($selected_active == 0) ? 'selected' : ''; ?>>Nonaktif</option>
        </select>
      </div>
      <button type="submit" class="btn bg-gradient-primary btn-sm">Simpan User</button>
      <a href="<?= base_url('users'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </form>
  </div>
</div>
