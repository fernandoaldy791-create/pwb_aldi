<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Data Pesanan</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">

          <?php if ($this->session->flashdata('message')) : ?>
            <?= $this->session->flashdata('message') ?>
          <?php endif ?>

          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Item</th>
                <th>Total Pesanan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($list_pesanan)) : ?>
                <tr>
                  <td colspan="7" class="text-center">Belum ada data pesanan.</td>
                </tr>
              <?php else : ?>
                <?php $no = 1;
                foreach ($list_pesanan as $pesanan) : ?>
                  <tr>
                    <td><?= $no ?></td>
                    <td><?= htmlspecialchars($pesanan['tanggal_pesanan']) ?></td>
                    <td><?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></td>
                    <td>
                      <?php if (!empty($pesanan['items'])) : ?>
                        <ul class="mb-0 pl-3">
                          <?php foreach ($pesanan['items'] as $item) : ?>
                            <li><?= htmlspecialchars($item['nama_produk'] ?? '-') ?> - Rp. <?= number_format($item['harga'] ?? 0) ?> - Jumlah <?= (int) ($item['jumlah'] ?? 0) ?></li>
                          <?php endforeach; ?>
                        </ul>
                      <?php else : ?>
                        <span class="text-muted">Tidak ada item.</span>
                      <?php endif; ?>
                    </td>
                    <td>Rp. <?= number_format($pesanan['total_pesanan'] ?? 0) ?></td>
                    <td>
                      <?= htmlspecialchars($pesanan['status_pembayaran'] ?? 'Menunggu Pembayaran') ?>
                    </td>
                    <td>
                      <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-success">Cetak Struk</span></a>
                      <a href="#" onclick="return false;"><span class="badge bg-secondary">Data Kirim</span></a><br>
                      <a href="#" onclick="return false;"><span class="badge bg-warning">Cetak Kirim</span></a>
                      <a href="#" onclick="return false;"><span class="badge bg-primary">Input Pengiriman</span></a>
                    </td>
                  </tr>
                <?php $no++;
                endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </section>
</div>
