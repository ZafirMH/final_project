<?php /** @var string $title @var array|null $item @var array $suppliers */ ?>
<div class="card shadow-sm col-md-8">
  <div class="card-header pb-0">
    <h6><?= $title; ?></h6>
  </div>
  <div class="card-body">
    <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>

    <form method="post" action="<?= base_url($item ? 'bahan/update/' . $item['id'] : 'bahan/store'); ?>">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-control-label">Kode Bahan</label>
          <input type="text" name="kode_bahan" class="form-control" value="<?= set_value('kode_bahan', isset($item['kode_bahan']) ? $item['kode_bahan'] : ''); ?>" placeholder="BHN-007" required>
        </div>
        <div class="col-md-8 mb-3">
          <label class="form-control-label">Nama Bahan</label>
          <input type="text" name="nama_bahan" class="form-control" value="<?= set_value('nama_bahan', isset($item['nama_bahan']) ? $item['nama_bahan'] : ''); ?>" placeholder="Contoh: Biji Kopi Arabika" required>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-control-label">Supplier</label>
          <?php $selected_sup = set_value('supplier_id', isset($item['supplier_id']) ? $item['supplier_id'] : ''); ?>
          <select name="supplier_id" class="form-control">
            <option value="">-- Pilih Supplier --</option>
            <?php foreach ($suppliers as $s): ?>
              <option value="<?= $s['id']; ?>" <?= ($selected_sup == $s['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($s['nama_supplier']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-control-label">Satuan</label>
          <?php $selected_satuan = set_value('satuan', isset($item['satuan']) ? $item['satuan'] : 'gram'); ?>
          <select name="satuan" class="form-control" required>
            <?php foreach (['gram', 'kg', 'ml', 'liter', 'pcs', 'botol', 'pack'] as $sat): ?>
              <option value="<?= $sat; ?>" <?= ($selected_satuan == $sat) ? 'selected' : ''; ?>><?= $sat; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-control-label">Stok Saat Ini</label>
          <input type="number" name="stok" min="0" class="form-control" value="<?= set_value('stok', isset($item['stok']) ? $item['stok'] : 0); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-control-label">Batas Stok Minimum</label>
          <input type="number" name="stok_minimum" min="0" class="form-control" value="<?= set_value('stok_minimum', isset($item['stok_minimum']) ? $item['stok_minimum'] : 0); ?>" required>
        </div>
      </div>

      <button type="submit" class="btn bg-gradient-primary btn-sm">Simpan Bahan</button>
      <a href="<?= base_url('bahan'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </form>
  </div>
</div>
