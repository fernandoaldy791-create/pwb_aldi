<style>
  @media print {
    .no-print { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
    .card { border: 0 !important; box-shadow: none !important; }
    .table-responsive { overflow: visible !important; }
    .report-print-title { display: block !important; }
  }
  .report-print-title { display: none; text-align: center; margin: 0 0 1rem; }
</style>

<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Laporan Penjualan</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
    <h2 class="report-print-title">LAPORAN PENJUALAN PERIODE <?= html_escape($periode) ?></h2>
    <form method="get" action="<?= site_url('admin/laporan') ?>" class="no-print mb-3">
      <div class="form-group mb-0">
        <input class="form-control mb-1" type="date" name="tanggal_awal" aria-label="Tanggal awal" value="<?= html_escape($tanggal_awal) ?>" required>
        <input class="form-control" type="date" name="tanggal_akhir" aria-label="Tanggal akhir" value="<?= html_escape($tanggal_akhir) ?>" required>
      </div>
      <button class="btn btn-primary mt-2" type="submit">Tampil</button>
      <button class="btn btn-success mt-2" type="button" onclick="window.print()">Cetak</button>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead><tr><th style="width:10%">No</th><th style="width:38%">Tanggal</th><th style="width:18%">Nama</th><th>Total Pesanan</th></tr></thead>
        <tbody>
          <?php if (empty($laporan)): ?>
            <tr><td colspan="4" class="text-center">Tidak ada penjualan pada rentang tanggal ini.</td></tr>
          <?php else: foreach ($laporan as $index => $row): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td><?= html_escape($row['tanggal_pesanan']) ?></td>
              <td><?= html_escape($row['nama_pelanggan'] ?? '-') ?></td>
              <td>Rp. <?= number_format((float) $row['total_pesanan'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
        <tfoot><tr><th colspan="3" class="text-right">Grand Total</th><th>Rp. <?= number_format((float) $grand_total, 0, ',', '.') ?></th></tr></tfoot>
      </table>
    </div>
  </div></div></div></section>
</div>
