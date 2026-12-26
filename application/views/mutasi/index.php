<?php /** @var array $bahan @var array $mutasi */ ?>
<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger text-white text-sm"><?= $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Catat Mutasi Stok</h6>
      </div>
      <div class="card-body">
        <form method="post" action="<?= base_url('mutasi/store'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-control-label">Bahan Baku</label>
            <select name="bahan_id" class="form-control" required>
              <option value="">-- Pilih Bahan --</option>
              <?php foreach ($bahan as $b): ?>
                <option value="<?= $b['id']; ?>">
                  <?= htmlspecialchars($b['nama_bahan']); ?> (Stok: <?= number_format($b['stok']); ?> <?= htmlspecialchars($b['satuan']); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-control-label">Jenis Transaksi</label>
            <select name="jenis" class="form-control" required>
              <option value="keluar" <?= ($this->session->userdata('role_id') == 3) ? 'selected' : ''; ?>>Keluar (Pemakaian / Rusak)</option>
              <option value="masuk" <?= ($this->session->userdata('role_id') != 3) ? 'selected' : ''; ?>>Masuk (Restok Supplier)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-control-label">Jumlah</label>
            <input type="number" name="jumlah" min="1" class="form-control" placeholder="Masukkan jumlah" required>
          </div>

          <div class="mb-3">
            <label class="form-control-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pemakaian shift pagi / Restok mingguan"></textarea>
          </div>

          <button type="submit" class="btn bg-gradient-primary btn-sm w-100 mb-0">Simpan Transaksi</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Riwayat Mutasi Stok</h6>
      </div>
      <div class="card-body px-0 pt-2 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Tanggal</th>
                <th class="text-secondary text-xxs font-weight-bolder">Bahan Baku</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Jenis</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Jumlah</th>
                <th class="text-secondary text-xxs font-weight-bolder">Petugas &amp; Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($mutasi)): ?>
                <tr>
                  <td colspan="5" class="text-center text-sm text-secondary py-4">Belum ada riwayat mutasi stok.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($mutasi as $m): ?>
                  <tr>
                    <td class="ps-4 text-sm text-secondary"><?= date('d/m/Y', strtotime($m['tanggal'])); ?></td>
                    <td class="text-sm font-weight-bold"><?= htmlspecialchars($m['nama_bahan']); ?></td>
                    <td class="text-center">
                      <span class="badge <?= ($m['jenis'] === 'masuk') ? 'bg-gradient-success' : 'bg-gradient-warning'; ?>">
                        <?= ucfirst($m['jenis']); ?>
                      </span>
                    </td>
                    <td class="text-center text-sm font-weight-bold">
                      <?= ($m['jenis'] === 'masuk' ? '+' : '-'); ?><?= number_format($m['jumlah']); ?> <?= htmlspecialchars($m['satuan']); ?>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0"><?= htmlspecialchars($m['nama_petugas']); ?></p>
                      <p class="text-xs text-secondary mb-0"><?= htmlspecialchars($m['keterangan'] ? $m['keterangan'] : '-'); ?></p>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
