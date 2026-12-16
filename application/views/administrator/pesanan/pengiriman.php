<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Pengiriman Pesanan #<?= (int) $pesanan['id_pesanan'] ?></h1></div></section>
  <section class="content"><div class="container-fluid">
    <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div><?php endif; ?>
    <?php if (validation_errors()): ?><div class="alert alert-danger"><?= validation_errors() ?></div><?php endif; ?>
    <div class="card"><div class="card-body">
      <p><strong>Pelanggan:</strong> <?= html_escape($pesanan['nama_pelanggan'] ?: '-') ?></p>
      <p><strong>Alamat:</strong> <?= html_escape(trim(($pesanan['alamat'] ?: '-') . ', ' . ($pesanan['kota'] ?: '') . ', ' . ($pesanan['provinsi'] ?: '') . ' ' . ($pesanan['kode_pos'] ?: ''))) ?></p>
      <?php if (empty($ekspedisi)): ?><div class="alert alert-warning">Belum ada ekspedisi aktif. Aktifkan ekspedisi terlebih dahulu.</div><?php endif; ?>
      <?= form_open('admin/pengiriman/simpan/' . (int) $pesanan['id_pesanan']) ?>
        <div class="form-group"><label for="ekspedisi">Ekspedisi</label><select class="form-control" name="ekspedisi" id="ekspedisi" required>
          <option value="">Pilih ekspedisi</option>
          <?php foreach ($ekspedisi as $row): ?><option value="<?= html_escape($row['nama_ekspedisi068']) ?>" <?= set_select('ekspedisi', $row['nama_ekspedisi068'], !empty($pengiriman) && $pengiriman['ekspedisi'] === $row['nama_ekspedisi068']) ?>><?= html_escape($row['nama_ekspedisi068'] . ' - ' . $row['jenis_layanan068']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="form-group"><label for="tanggal_kirim">Tanggal kirim</label><input class="form-control" type="date" name="tanggal_kirim" id="tanggal_kirim" value="<?= set_value('tanggal_kirim', $pengiriman['tanggal_kirim'] ?? '') ?>"></div>
        <div class="form-group"><label for="no_resi">Nomor resi</label><input class="form-control" type="text" name="no_resi" id="no_resi" maxlength="100" value="<?= set_value('no_resi', $pengiriman['no_resi'] ?? '') ?>"></div>
        <button class="btn btn-primary" type="submit" <?= empty($ekspedisi) ? 'disabled' : '' ?>>Simpan Pengiriman</button>
        <a class="btn btn-secondary" href="<?= site_url('admin/pesanan') ?>">Kembali</a>
      <?= form_close() ?>
    </div></div>
  </div></section>
</div>
