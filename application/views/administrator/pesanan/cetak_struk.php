<style>
  @media print {
    .no-print { display: none !important; }
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Struk Pesanan #<?= (int) ($pesanan['id_pesanan'] ?? 0) ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">

          <p><strong>Tanggal:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
          <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
          <p><strong>Status:</strong> <?= htmlspecialchars($pembayaran['status'] ?? 'Menunggu Pembayaran') ?></p>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; $hitung = 0;
              foreach ($items as $item) :
                $sub = ((int) ($item['harga'] ?? 0)) * ((int) ($item['jumlah'] ?? 0));
                $hitung += $sub; ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($item['nama_produk'] ?? '-') ?></td>
                  <td>Rp. <?= number_format($item['harga'] ?? 0) ?></td>
                  <td><?= (int) ($item['jumlah'] ?? 0) ?></td>
                  <td>Rp. <?= number_format($sub) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="4" class="text-right"><strong>Total</strong></td>
                <td><strong>Rp. <?= number_format($pesanan['total_pesanan'] ?? $hitung) ?></strong></td>
              </tr>
            </tfoot>
          </table>

          <div class="no-print">
            <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-success">Cetak</button>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>
