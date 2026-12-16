<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Data Pesanan</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
    <?php foreach (array('success', 'error', 'message') as $notice): ?>
      <?php if ($this->session->flashdata($notice)): ?><div class="alert alert-<?= $notice === 'success' ? 'success' : 'info' ?>"><?= $this->session->flashdata($notice) ?></div><?php endif; ?>
    <?php endforeach; ?>
    <div class="table-responsive"><table class="table table-bordered table-hover align-middle">
      <thead><tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Item Pesanan</th><th>Total</th><th>Pembayaran / Pengiriman</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php if (empty($list_pesanan)): ?><tr><td colspan="7" class="text-center">Belum ada data pesanan.</td></tr>
        <?php else: foreach ($list_pesanan as $no => $pesanan): $shipment = $pesanan['pengiriman'] ?? null; $is_paid = ($pesanan['status_pembayaran'] ?? '') === 'Bayar'; ?>
          <tr>
            <td><?= $no + 1 ?></td>
            <td><?= html_escape($pesanan['tanggal_pesanan'] ?? '-') ?></td>
            <td><?= html_escape($pesanan['nama_pelanggan'] ?? '-') ?></td>
            <td><ul class="mb-0 pl-3"><?php if (!empty($pesanan['items'])): foreach ($pesanan['items'] as $item): ?><li><?= html_escape($item['nama_produk'] ?? '-') ?> - Rp <?= number_format((float) ($item['harga'] ?? 0), 0, ',', '.') ?> - Jumlah <?= (int) ($item['jumlah'] ?? 0) ?></li><?php endforeach; else: ?><li class="text-muted">Tidak ada item.</li><?php endif; ?></ul></td>
            <td>Rp <?= number_format((float) ($pesanan['total_pesanan'] ?? 0), 0, ',', '.') ?></td>
            <td>
              <span class="badge badge-<?= $is_paid ? 'success' : 'secondary' ?>"><?= html_escape($pesanan['status_pembayaran'] ?? 'Menunggu Pembayaran') ?></span><br>
              <?php if ($shipment): ?>
                <span class="badge badge-<?= !empty($shipment['tanggal_kirim']) ? 'info' : 'secondary' ?> mt-1"><?= !empty($shipment['tanggal_kirim']) ? 'Sudah Dikirim' : 'Belum Dikirim' ?></span>
                <?php if (!empty($shipment['ekspedisi'])): ?><div class="small text-muted mt-1"><?= html_escape($shipment['ekspedisi']) ?><?= !empty($shipment['no_resi']) ? ' - ' . html_escape($shipment['no_resi']) : '' ?></div><?php endif; ?>
                <?php if (!empty($shipment['tanggal_kirim'])): ?><div class="small text-muted">(<?= html_escape($shipment['tanggal_kirim']) ?>)</div><?php endif; ?>
              <?php else: ?>
                <span class="badge badge-secondary mt-1">Belum Dikirim</span>
              <?php endif; ?>
            </td>
            <td class="text-nowrap">
              <a href="<?= site_url('admin/pesanan/cetak/' . (int) $pesanan['id_pesanan']) ?>" class="badge badge-success">Cetak Struk</a>
              <?php if ($shipment): ?>
                <a href="<?= site_url('admin/pengiriman/data/' . (int) $pesanan['id_pesanan']) ?>" class="badge badge-secondary">Data Kirim</a><br>
                <a href="<?= site_url('admin/pengiriman/cetak/' . (int) $pesanan['id_pesanan']) ?>" class="badge badge-warning mt-1">Cetak Kirim</a>
                <a href="<?= site_url('admin/pengiriman/' . (int) $pesanan['id_pesanan']) ?>" class="badge badge-primary mt-1">Ubah Pengiriman</a>
              <?php else: ?>
                <br><a href="<?= site_url('admin/pengiriman/' . (int) $pesanan['id_pesanan']) ?>" class="badge badge-primary mt-1">Input Pengiriman</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div></div></div></section>
</div>
