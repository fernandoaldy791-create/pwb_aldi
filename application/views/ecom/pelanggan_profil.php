<?php
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>

<div class="bg-light py-5 text-center mb-4">
    <h1 class="h4 mb-2">Profil Pelanggan</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profil</li>
        </ol>
    </nav>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <tbody>
                        <tr>
                            <th scope="row" class="w-50">Nama Lengkap</th>
                            <td><?= $escape($pelanggan['nama_pelanggan']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td><?= $escape($pelanggan['email']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">No Telpon</th>
                            <td><?= $escape($pelanggan['telp_pelanggan']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Alamat</th>
                            <td><?= $escape($pelanggan['alamat']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Kota</th>
                            <td><?= $escape($pelanggan['kota']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Kode Pos</th>
                            <td><?= $escape($pelanggan['kode_pos']) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Provinsi</th>
                            <td><?= $escape($pelanggan['provinsi']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
