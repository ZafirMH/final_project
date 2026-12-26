<?php /** @var string $tanggal_awal @var string $tanggal_akhir @var string $jenis @var array $laporan @var int $total_masuk @var int $total_keluar */ ?>
<div class="card shadow-sm mb-4 no-print">
  <div class="card-header pb-0">
    <h6>Filter Laporan Mutasi Stok</h6>
  </div>
  <div class="card-body">
    <form method="get" action="<?= base_url('laporan'); ?>" class="row align-items-end">
      <div class="col-md-3 mb-2">
        <label class="form-control-label">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" class="form-control" value="<?= htmlspecialchars($tanggal_awal); ?>">
      </div>
      <div class="col-md-3 mb-2">
        <label class="form-control-label">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" class="form-control" value="<?= htmlspecialchars($tanggal_akhir); ?>">
      </div>
      <div class="col-md-3 mb-2">
        <label class="form-control-label">Jenis Transaksi</label>
        <select name="jenis" class="form-control">
          <option value="semua" <?= ($jenis === 'semua') ? 'selected' : ''; ?>>Semua</option>
          <option value="masuk" <?= ($jenis === 'masuk') ? 'selected' : ''; ?>>Masuk</option>
          <option value="keluar" <?= ($jenis === 'keluar') ? 'selected' : ''; ?>>Keluar</option>
        </select>
      </div>
      <div class="col-md-3 mb-2 d-flex gap-2">
        <button type="submit" class="btn bg-gradient-primary btn-sm mb-0 flex-fill">Tampilkan</button>
        <button type="button" onclick="window.print()" class="btn bg-gradient-success btn-sm mb-0 flex-fill">Cetak Laporan</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="print-only text-center mb-4">
      <h4 class="mb-0">KEDAI KOPI SENJA</h4>
      <p class="text-sm mb-1">Laporan Mutasi Stok Bahan Baku</p>
      <p class="text-xs text-secondary mb-0">
        Periode: <?= date('d/m/Y', strtotime($tanggal_awal)); ?> s.d. <?= date('d/m/Y', strtotime($tanggal_akhir)); ?>
        | Jenis: <?= ucfirst($jenis); ?>
      </p>
      <hr>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
      <div>
        <h6 class="mb-0">Rekap Transaksi Mutasi Stok</h6>
        <p class="text-xs text-secondary mb-0">
          Periode <?= date('d/m/Y', strtotime($tanggal_awal)); ?> s.d. <?= date('d/m/Y', strtotime($tanggal_akhir)); ?>
          &bull; Masuk: <strong><?= $total_masuk; ?></strong> &bull; Keluar: <strong><?= $total_keluar; ?></strong>
        </p>
      </div>
      <span class="badge bg-gradient-info">Total: <?= count($laporan); ?> Transaksi</span>
    </div>

    <div class="table-responsive">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-secondary text-xxs font-weight-bolder">No</th>
            <th class="text-secondary text-xxs font-weight-bolder">Tanggal</th>
            <th class="text-secondary text-xxs font-weight-bolder">Kode &amp; Nama Bahan</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Jenis</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Jumlah</th>
            <th class="text-secondary text-xxs font-weight-bolder">Petugas</th>
            <th class="text-secondary text-xxs font-weight-bolder">Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($laporan)): ?>
            <tr>
              <td colspan="7" class="text-center text-sm text-secondary py-4">
                Tidak ada data transaksi pada periode yang dipilih.
              </td>
            </tr>
          <?php else: ?>
            <?php $no = 1; foreach ($laporan as $row): ?>
              <tr>
                <td class="text-sm"><?= $no++; ?></td>
                <td class="text-sm"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                <td class="text-sm">
                  <span class="font-weight-bold"><?= htmlspecialchars($row['nama_bahan']); ?></span>
                  <span class="text-xs text-secondary d-block"><?= htmlspecialchars($row['kode_bahan']); ?></span>
                </td>
                <td class="text-center">
                  <span class="badge <?= ($row['jenis'] === 'masuk') ? 'bg-gradient-success' : 'bg-gradient-warning'; ?>">
                    <?= ucfirst($row['jenis']); ?>
                  </span>
                </td>
                <td class="text-center text-sm font-weight-bold">
                  <?= number_format($row['jumlah']); ?> <?= htmlspecialchars($row['satuan']); ?>
                </td>
                <td class="text-sm"><?= htmlspecialchars($row['nama_petugas']); ?></td>
                <td class="text-sm text-secondary"><?= htmlspecialchars($row['keterangan'] ? $row['keterangan'] : '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="print-only mt-5">
      <div class="row">
        <div class="col-8"></div>
        <div class="col-4 text-center">
          <p class="text-xs mb-5">Dicetak pada <?= date('d/m/Y H:i'); ?><br>Pemilik / Kepala Toko</p>
          <p class="text-sm font-weight-bold mt-4">( _______________________ )</p>
        </div>
      </div>
    </div>
  </div>
</div>
