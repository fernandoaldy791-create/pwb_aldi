<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Data Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
        <!-- Satu blok tabel untuk setiap id_pesanan -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Pesanan #<?= $order['id_pesanan'] ?></strong>
                <small class="text-muted">
                    Tanggal Pesanan: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                </small>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($item['gambar'])): ?>
                                            <img src="<?= $item['gambar'] ?>"
                                                alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['harga'] ?? 0) ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="3" class="text-end"><strong>Total Pesanan:</strong></td>
                            <td><strong>Rp <?= number_format($order['total_pesanan']) ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-muted small">
                                <?php if (($order['status_pembayaran'] ?? '') === 'Bayar' && !empty($order['pengiriman'])): ?>
                                    Pengiriman:<br>
                                    <span class="badge bg-info text-white">
                                        <?= htmlspecialchars($order['pengiriman']['ekspedisi'] ?? '-') ?><?= !empty($order['pengiriman']['no_resi']) ? ' - ' . htmlspecialchars($order['pengiriman']['no_resi']) : '' ?>
                                    </span>
                                    <?php if (!empty($order['pengiriman']['tanggal_kirim'])): ?>
                                        <span class="ms-2">(<?= htmlspecialchars($order['pengiriman']['tanggal_kirim']) ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white ms-2">Belum Dikirim</span>
                                    <?php endif; ?>
                                <?php elseif (($order['status_pembayaran'] ?? '') === 'Bayar'): ?>
                                    Status pengiriman akan tampil setelah data pengiriman diinput.
                                <?php else: ?>
                                    Status kirim muncul setelah bayar.
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (($order['status_pembayaran'] ?? '') === 'Bayar'): ?>
                                    <span class="btn btn-secondary btn-sm disabled"><i class="fas fa-check-circle"></i> Sudah dibayar</span>
                                <?php else: ?>
                                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>
