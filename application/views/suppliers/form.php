<?php /** @var string $title @var array|null $supplier */ ?>
<div class="card shadow-sm col-md-8">
  <div class="card-header pb-0">
    <h6><?= $title; ?></h6>
  </div>
  <div class="card-body">
    <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>

    <form method="post" action="<?= base_url($supplier ? 'suppliers/update/' . $supplier['id'] : 'suppliers/store'); ?>">
      <div class="mb-3">
        <label class="form-control-label">Nama Supplier</label>
        <input type="text" name="nama_supplier" class="form-control" value="<?= set_value('nama_supplier', isset($supplier['nama_supplier']) ? $supplier['nama_supplier'] : ''); ?>" placeholder="Contoh: PT Roastery Nusantara" required>
      </div>
      <div class="mb-3">
        <label class="form-control-label">No. Telepon</label>
        <input type="text" name="telepon" class="form-control" value="<?= set_value('telepon', isset($supplier['telepon']) ? $supplier['telepon'] : ''); ?>" placeholder="Contoh: 081234567890">
      </div>
      <div class="mb-3">
        <label class="form-control-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap supplier"><?= set_value('alamat', isset($supplier['alamat']) ? $supplier['alamat'] : ''); ?></textarea>
      </div>
      <button type="submit" class="btn bg-gradient-primary btn-sm">Simpan Supplier</button>
      <a href="<?= base_url('suppliers'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </form>
  </div>
</div>
