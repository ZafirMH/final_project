<?php /** @var int $total_bahan @var int $stok_menipis_count @var int $masuk_hari_ini @var int $keluar_hari_ini @var array $bahan_menipis */ ?>
<div class="row">
  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Total Jenis Bahan</p>
              <h5 class="font-weight-bolder mb-0 mt-1"><?= $total_bahan; ?></h5>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
              <i class="ni ni-box-2 text-lg opacity-10"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Stok Menipis</p>
              <h5 class="font-weight-bolder mb-0 mt-1 text-danger"><?= $stok_menipis_count; ?></h5>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
              <i class="ni ni-bell-55 text-lg opacity-10"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Stok Masuk Hari Ini</p>
              <h5 class="font-weight-bolder mb-0 mt-1"><?= $masuk_hari_ini; ?> <span class="text-xs font-weight-normal text-secondary">Transaksi</span></h5>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
              <i class="ni ni-bold-down text-lg opacity-10"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Pemakaian Hari Ini</p>
              <h5 class="font-weight-bolder mb-0 mt-1"><?= $keluar_hari_ini; ?> <span class="text-xs font-weight-normal text-secondary">Transaksi</span></h5>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
              <i class="ni ni-bold-up text-lg opacity-10"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Peringatan Bahan Baku Stok Menipis</h6>
          <p class="text-xs text-secondary mb-0">Daftar bahan dengan stok saat ini &le; batas stok minimum</p>
        </div>
        <a href="<?= base_url('mutasi'); ?>" class="btn btn-sm bg-gradient-primary mb-0">Catat Mutasi Stok</a>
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
                <th class="text-secondary text-xxs font-weight-bolder text-center">Stok Minimum</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($bahan_menipis)): ?>
                <tr>
                  <td colspan="6" class="text-center text-sm text-secondary py-4">
                    Semua bahan baku dalam kondisi stok aman.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($bahan_menipis as $b): ?>
                  <tr>
                    <td class="ps-4 text-sm font-weight-bold"><?= htmlspecialchars($b['kode_bahan']); ?></td>
                    <td class="text-sm"><?= htmlspecialchars($b['nama_bahan']); ?></td>
                    <td class="text-sm text-secondary"><?= htmlspecialchars($b['nama_supplier'] ? $b['nama_supplier'] : '-'); ?></td>
                    <td class="text-center text-sm font-weight-bold text-danger">
                      <?= number_format($b['stok']); ?> <?= htmlspecialchars($b['satuan']); ?>
                    </td>
                    <td class="text-center text-sm text-secondary">
                      <?= number_format($b['stok_minimum']); ?> <?= htmlspecialchars($b['satuan']); ?>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-gradient-danger">Stok Menipis</span>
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
