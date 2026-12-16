<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Data Pengiriman Pesanan #<?= (int) $pengiriman['pesanan_id'] ?></h1></div></section>
  <section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
    <dl class="row">
      <dt class="col-sm-3">Penerima</dt><dd class="col-sm-9"><?= html_escape($pengiriman['nama_pelanggan'] ?? '-') ?></dd>
      <dt class="col-sm-3">Nomor telepon</dt><dd class="col-sm-9"><?= html_escape($pengiriman['telp_pelanggan'] ?? '-') ?></dd>
      <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9"><?= nl2br(html_escape(trim(($pengiriman['alamat'] ?? '-') . ', ' . ($pengiriman['kota'] ?? '') . ', ' . ($pengiriman['provinsi'] ?? '') . ' ' . ($pengiriman['kode_pos'] ?? '')))) ?></dd>
      <dt class="col-sm-3">Ekspedisi</dt><dd class="col-sm-9"><?= html_escape($pengiriman['ekspedisi'] ?? '-') ?></dd>
      <dt class="col-sm-3">Nomor resi</dt><dd class="col-sm-9"><?= html_escape($pengiriman['no_resi'] ?: '-') ?></dd>
      <dt class="col-sm-3">Tanggal kirim</dt><dd class="col-sm-9"><?= html_escape($pengiriman['tanggal_kirim'] ?: 'Belum dikirim') ?></dd>
    </dl>
    <a class="btn btn-secondary" href="<?= site_url('admin/pesanan') ?>">Kembali</a>
    <a class="btn btn-primary" href="<?= site_url('admin/pengiriman/' . (int) $pengiriman['pesanan_id']) ?>">Ubah Pengiriman</a>
    <a class="btn btn-warning" href="<?= site_url('admin/pengiriman/cetak/' . (int) $pengiriman['pesanan_id']) ?>">Cetak Kirim</a>
  </div></div></div></section>
</div>
