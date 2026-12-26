<?php /** @var array $bahan */ ?>
<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6>Daftar Master Bahan Baku</h6>
    <a href="<?= base_url('bahan/create'); ?>" class="btn btn-sm bg-gradient-primary mb-0">+ Tambah Bahan</a>
  </div>
  <div class="card-body px-0 pt-2 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-secondary text-xxs font-weight-bolder ps-4">Kode</th>
            <th class="text-secondary text-xxs font-weight-bolder">Nama Bahan</th>
            <th class="text-secondary text-xxs font-weight-bolder">Supplier</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Stok Saat Ini</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Batas Minimum</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($bahan)): ?>
            <tr>
              <td colspan="7" class="text-center text-sm text-secondary py-4">Belum ada data bahan baku.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($bahan as $b): ?>
              <?php $menipis = ((int) $b['stok'] <= (int) $b['stok_minimum']); ?>
              <tr>
                <td class="ps-4 text-sm font-weight-bold"><?= htmlspecialchars($b['kode_bahan']); ?></td>
                <td class="text-sm"><?= htmlspecialchars($b['nama_bahan']); ?></td>
                <td class="text-sm text-secondary"><?= htmlspecialchars($b['nama_supplier'] ? $b['nama_supplier'] : '-'); ?></td>
                <td class="text-center text-sm font-weight-bold">
                  <?= number_format($b['stok']); ?> <?= htmlspecialchars($b['satuan']); ?>
                </td>
                <td class="text-center text-sm text-secondary">
                  <?= number_format($b['stok_minimum']); ?> <?= htmlspecialchars($b['satuan']); ?>
                </td>
                <td class="text-center">
                  <span class="badge <?= $menipis ? 'bg-gradient-danger' : 'bg-gradient-success'; ?>">
                    <?= $menipis ? 'Stok Menipis' : 'Stok Aman'; ?>
                  </span>
                </td>
                <td class="text-center">
                  <a href="<?= base_url('bahan/edit/' . $b['id']); ?>" class="btn btn-xs bg-gradient-warning mb-0">Edit</a>
                  <a href="<?= base_url('bahan/delete/' . $b['id']); ?>" onclick="return confirm('Hapus bahan baku ini?')" class="btn btn-xs bg-gradient-danger mb-0">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
