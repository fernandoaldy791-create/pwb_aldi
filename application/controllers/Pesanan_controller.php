
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');

        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            exit;
        }
    }

    // Menampilkan riwayat pesanan pelanggan
    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');

        $pesanan = $this->pesanan_model
            ->get_by_pelanggan($pelanggan_id);

        if (!$pesanan) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-info">
                    Anda belum memiliki pesanan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];

        foreach ($pesanan as $item) {

            $id_pesanan = $item['id_pesanan'];

            $pesanan_produk = $this->pesanan_produk_model
                ->get_by_id_pesanan($id_pesanan);

            $produk_data = [];

            foreach ($pesanan_produk as $produk_item) {

                $produk = $this->produk_model
                    ->get_by_id($produk_item['produk_id']);

                if ($produk) {

                    $gambar_produk = $this->produk_gambar_model
                        ->get_by_produk_id($produk_item['produk_id']);

                    $produk_item['harga'] = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];

                    $produk_item['gambar'] = !empty($gambar_produk)
                        ? base_url(
                            'uploads/produk/' .
                            $gambar_produk[0]['nama_gambar']
                        )
                        : null;

                    $produk_data[] = $produk_item;
                }
            }

            $item['produk'] = $produk_data;

            $pembayaran = $this->pembayaran_model
                ->get_by_pesanan($id_pesanan);

            $item['status_pembayaran'] = $pembayaran
                ? $pembayaran['status']
                : 'Menunggu Pembayaran';

            $item['pengiriman'] = $this->db->table_exists('pengiriman')
                ? $this->db->get_where('pengiriman', array('pesanan_id' => (int) $id_pesanan))->row_array()
                : null;

            $data['pesanan'][] = $item;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    // Proses checkout / membuat pesanan
    public function tambah_pesanan()
    {
        $pelanggan_id = $this->session->userdata('id');

        $id_keranjang = $this->input->post('keranjang_id');

        // Validasi keranjang milik pelanggan
        if (empty($id_keranjang)) {
            redirect('keranjang');
            return;
        }

        $keranjang = $this->keranjang_model
            ->getKeranjangByIdAndPelanggan(
                $id_keranjang,
                $pelanggan_id
            );

        if (!$keranjang) {

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Keranjang tidak ditemukan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Ambil produk dalam keranjang
        $keranjang_produk = $this->keranjang_produk_model
            ->get_by_keranjang($id_keranjang);

        if (empty($keranjang_produk)) {

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Keranjang masih kosong.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Periksa semua stok sebelum checkout
        foreach ($keranjang_produk as $item) {

            $produk = $this->produk_model
                ->get_by_id($item['produk_id']);

            $jumlah = (int) $item['jumlah'];

            if (
                !$produk ||
                $jumlah <= 0 ||
                (int) $produk['stok'] < $jumlah
            ) {

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Stok produk tidak cukup atau produk tidak ditemukan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }
        }

        // Mulai transaksi database
        $this->db->trans_begin();

        // Data pesanan
        $data_pesanan = [
            'pelanggan_id' => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $keranjang['total']
        ];

        // Simpan pesanan
        $id_pesanan = $this->pesanan_model
            ->tambah($data_pesanan);

        if (!$id_pesanan) {

            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Gagal membuat pesanan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Simpan detail produk dan kurangi stok
        foreach ($keranjang_produk as $item) {

            $produk = $this->produk_model
                ->get_by_id($item['produk_id']);

            if (!$produk) {

                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Produk tidak ditemukan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            $jumlah = (int) $item['jumlah'];

            // Periksa ulang stok
            if ($jumlah <= 0 || (int) $produk['stok'] < $jumlah) {

                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Stok produk tidak mencukupi.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            // Data detail pesanan
            $data_produk = [
                'pesanan_id' => $id_pesanan,
                'produk_id' => $item['produk_id'],
                'jumlah' => $jumlah
            ];

            // Simpan detail pesanan
            $berhasil = $this->pesanan_produk_model
                ->tambah($data_produk);

            if (!$berhasil) {

                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Gagal menyimpan detail pesanan.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            // Kurangi stok produk
            $stok_baru = (int) $produk['stok'] - $jumlah;

            $this->produk_model->ubah(
                ['stok' => $stok_baru],
                $item['produk_id']
            );
        }

        // Hapus keranjang dalam transaksi yang sama
        $this->keranjang_model->hapus($id_keranjang);

        $this->keranjang_produk_model->hapus($id_keranjang);

        // Pastikan seluruh query berhasil
        if ($this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Checkout gagal. Silakan coba kembali.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Simpan seluruh perubahan
        $this->db->trans_commit();

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Pesanan berhasil dibuat.
            </div>'
        );

        redirect('pesanan');
    }
}
