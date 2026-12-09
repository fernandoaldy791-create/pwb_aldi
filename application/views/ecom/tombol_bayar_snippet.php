<?php /* Tempel di kartu pesanan pada view histori (pesanan_tugas) */ ?>
<?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
    <button type="button" class="btn btn-secondary btn-sm" disabled>
        <i class="fas fa-check-circle"></i>
        Sudah Bayar
    </button>
<?php else: ?>
    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
       class="btn btn-success btn-sm">
        <i class="fas fa-money-bill-wave"></i>
        Bayar Pesanan
    </a>
<?php endif; ?>
