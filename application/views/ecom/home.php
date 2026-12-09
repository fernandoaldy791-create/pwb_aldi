
<style>
    .produk-card {
        height: 100%;
        border: 1px solid #dedede;
        border-radius: 5px;
        overflow: hidden;
        transition: 0.2s ease;
    }

    .produk-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.10);
    }

    .produk-image {
        width: 100%;
        height: 276px;
        object-fit: cover;
        display: block;
        background-color: #f1f1f1;
    }

    .produk-placeholder {
        width: 100%;
        height: 276px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f1f1f1;
        color: #777;
    }

    .produk-card .card-body {
        padding: 20px;
    }

    .produk-nama {
        color: #0879e8;
        text-decoration: underline;
        font-size: 23px;
        font-weight: 500;
        display: inline-block;
        margin-bottom: 8px;
    }

    .produk-nama:hover {
        color: #0056b3;
    }

    .produk-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .produk-harga {
        display: flex;
        align-items: baseline;
        color: #222;
        margin: 0;
    }

    .produk-harga small {
        font-size: 16px;
        margin-right: 2px;
    }

    .produk-harga h4 {
        font-size: 26px;
        font-weight: 600;
        margin: 0;
    }

    .produk-terjual {
        font-size: 16px;
        color: #333;
        white-space: nowrap;
        margin: 0;
    }

    .btn-semua-produk {
        margin-top: 10px;
        margin-bottom: 30px;
        font-size: 18px;
        padding: 9px 17px;
    }

    @media (max-width: 576px) {
        .produk-image,
        .produk-placeholder {
            height: 240px;
        }

        .produk-nama {
            font-size: 20px;
        }

        .produk-harga h4 {
            font-size: 21px;
        }

        .produk-terjual {
            font-size: 14px;
        }
    }
</style>

<div class="container mb-3">

    <div class="row">

        <?php if (!empty($list_produk)) : ?>

            <?php foreach ($list_produk as $value) : ?>

                <?php
                $gambar = $gambar_model->get_by_produk_id(
                    $value['id_produk']
                );
                ?>

                <div class="col-12 col-sm-6 col-md-3 mb-4">

                    <div class="card produk-card shadow-sm">

                        <a href="<?= base_url('produk/' . $value['id_produk']); ?>">

                            <?php if (
                                !empty($gambar) &&
                                !empty($gambar[0]['nama_gambar'])
                            ) : ?>

                                <img
                                    src="<?= base_url('uploads/produk/' . rawurlencode($gambar[0]['nama_gambar'])); ?>"
                                    class="produk-image"
                                    alt="<?= htmlspecialchars($value['pd_nama']); ?>">

                            <?php else : ?>

                                <div class="produk-placeholder">
                                    Gambar belum tersedia
                                </div>

                            <?php endif; ?>

                        </a>

                        <div class="card-body">

                            <a
                                href="<?= base_url('produk/' . $value['id_produk']); ?>"
                                class="produk-nama">

                                <?= htmlspecialchars($value['pd_nama']); ?>

                            </a>

                            <div class="produk-info">

                                <div class="produk-harga">

                                    <small>Rp.</small>

                                    <h4>
                                        <?= number_format(
                                            $value['harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </h4>

                                </div>

                                <p class="produk-terjual">

                                    <?= number_format(
                                        (int) $value['terjual'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                    terjual

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else : ?>

            <div class="col-12 text-center">
                <p>Belum ada produk tersedia.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<div class="container text-center">

    <a
        href="<?= base_url('produk'); ?>"
        class="btn btn-outline-primary btn-semua-produk">

        Lihat Semua Produk

    </a>

</div>
