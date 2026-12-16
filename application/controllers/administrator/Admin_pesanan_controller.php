<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
        $this->load->model('ekspedisi2422500068_model');
    }

    public function index()
    {
        $list_pesanan = $this->pesanan_model->get_all_psnpel();

        // Lampirkan item + status pembayaran untuk tiap pesanan
        foreach ($list_pesanan as &$pesanan) {
            $id_pesanan = $pesanan['id_pesanan'];
            $pesanan['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $pesanan['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
            $pengiriman = $this->db->table_exists('pengiriman')
                ? $this->db->get_where('pengiriman', array('pesanan_id' => (int) $id_pesanan))->row_array()
                : null;
            $pesanan['pengiriman'] = $pengiriman;
            $pesanan['status_pengiriman'] = !empty($pengiriman['tanggal_kirim']) ? 'Dikirim' : null;
        }
        unset($pesanan);

        $data['list_pesanan'] = $list_pesanan;
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function cetak_struk($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        // Ambil data pelanggan via join agar ada nama
        $detail_pesanan = $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id')
            ->where('pesanan.id_pesanan', $id_pesanan)
            ->get()->row_array();

        $data['pesanan']    = $detail_pesanan;
        $data['items']      = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pembayaran'] = $this->pembayaran_model->get_by_pesanan($id_pesanan);

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_struk', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function pengiriman($id_pesanan)
    {
        if (!$this->db->table_exists('pengiriman')) {
            show_error('Tabel pengiriman belum ditemukan pada database yang dikonfigurasi.', 500);
            return;
        }
        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        $data['pesanan'] = $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota, pelanggan.provinsi, pelanggan.kode_pos')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left')
            ->where('pesanan.id_pesanan', (int) $id_pesanan)
            ->get()->row_array();
        $data['ekspedisi'] = $this->ekspedisi2422500068_model->get_active();
        $data['pengiriman'] = $this->db->get_where('pengiriman', array('pesanan_id' => (int) $id_pesanan))->row_array();

        $this->load->view('administrator/templates/header', array('title' => 'Input Pengiriman | PWB'));
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/pengiriman', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function simpan_pengiriman($id_pesanan)
    {
        if (!$this->db->table_exists('pengiriman')) {
            show_error('Tabel pengiriman belum ditemukan pada database yang dikonfigurasi.', 500);
            return;
        }
        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('no_resi', 'Nomor resi', 'trim|max_length[100]');
        $this->form_validation->set_rules('tanggal_kirim', 'Tanggal kirim', 'trim');
        if (!$this->form_validation->run()) {
            $this->pengiriman($id_pesanan);
            return;
        }

        $nama_ekspedisi = trim((string) $this->input->post('ekspedisi', TRUE));
        $ekspedisi = $this->ekspedisi2422500068_model->get_by_name($nama_ekspedisi);
        if (!$ekspedisi || $ekspedisi['status068'] !== 'Aktif') {
            $this->session->set_flashdata('error', 'Pilih ekspedisi yang masih aktif.');
            redirect('admin/pengiriman/' . (int) $id_pesanan);
            return;
        }

        $data = array(
            'pesanan_id' => (int) $id_pesanan,
            'ekspedisi' => $nama_ekspedisi,
            'no_resi' => trim((string) $this->input->post('no_resi', TRUE)),
            'tanggal_kirim' => $this->input->post('tanggal_kirim', TRUE) ?: null
        );
        $exists = $this->db->get_where('pengiriman', array('pesanan_id' => (int) $id_pesanan))->row_array();
        if ($exists) {
            $saved = $this->db->where('pesanan_id', (int) $id_pesanan)->update('pengiriman', $data);
        } else {
            $saved = $this->db->insert('pengiriman', $data);
        }

        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Data pengiriman berhasil disimpan.' : 'Data pengiriman gagal disimpan.');
        redirect('admin/pesanan');
    }

    public function cetak_pengiriman($id_pesanan)
    {
        if (!$this->db->table_exists('pengiriman')) {
            show_error('Tabel pengiriman belum ditemukan pada database yang dikonfigurasi.', 500);
            return;
        }
        $data['pengiriman'] = $this->db
            ->select('pengiriman.*, pesanan.tanggal_pesanan, pelanggan.nama_pelanggan, pelanggan.telp_pelanggan, pelanggan.alamat, pelanggan.kota, pelanggan.provinsi, pelanggan.kode_pos')
            ->from('pengiriman')
            ->join('pesanan', 'pesanan.id_pesanan = pengiriman.pesanan_id')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left')
            ->where('pengiriman.pesanan_id', (int) $id_pesanan)
            ->get()->row_array();
        if (!$data['pengiriman']) {
            show_404();
            return;
        }
        $this->load->view('administrator/pesanan/cetak_pengiriman', $data);
    }

    public function data_pengiriman($id_pesanan)
    {
        if (!$this->db->table_exists('pengiriman')) {
            show_error('Tabel pengiriman belum ditemukan pada database yang dikonfigurasi.', 500);
            return;
        }
        $data['pengiriman'] = $this->db
            ->select('pengiriman.*, pesanan.tanggal_pesanan, pelanggan.nama_pelanggan, pelanggan.telp_pelanggan, pelanggan.alamat, pelanggan.kota, pelanggan.provinsi, pelanggan.kode_pos')
            ->from('pengiriman')
            ->join('pesanan', 'pesanan.id_pesanan = pengiriman.pesanan_id')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left')
            ->where('pengiriman.pesanan_id', (int) $id_pesanan)
            ->get()->row_array();
        if (!$data['pengiriman']) {
            show_404();
            return;
        }
        $this->load->view('administrator/templates/header', array('title' => 'Data Pengiriman | PWB'));
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/data_pengiriman', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function laporan()
    {
        $tanggal_awal = $this->input->get('tanggal_awal', TRUE);
        $tanggal_akhir = $this->input->get('tanggal_akhir', TRUE);
        $awal = is_string($tanggal_awal) && $tanggal_awal !== ''
            ? DateTime::createFromFormat('!Y-m-d', $tanggal_awal)
            : false;
        $akhir = is_string($tanggal_akhir) && $tanggal_akhir !== ''
            ? DateTime::createFromFormat('!Y-m-d', $tanggal_akhir)
            : false;
        $awal_valid = $awal && $awal->format('Y-m-d') === $tanggal_awal;
        $akhir_valid = $akhir && $akhir->format('Y-m-d') === $tanggal_akhir;
        $tanggal_awal = $awal_valid ? $tanggal_awal : date('Y-m-01');
        $tanggal_akhir = $akhir_valid ? $tanggal_akhir : date('Y-m-d');

        $this->db->select('pesanan.id_pesanan, pesanan.tanggal_pesanan, pelanggan.nama_pelanggan, pesanan.total_pesanan');
        $this->db->from('pesanan');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id', 'left');
        $this->db->where('pesanan.tanggal_pesanan >=', $tanggal_awal . ' 00:00:00');
        $this->db->where('pesanan.tanggal_pesanan <=', $tanggal_akhir . ' 23:59:59');
        $data['laporan'] = $this->db->order_by('pesanan.tanggal_pesanan', 'DESC')->get()->result_array();
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $tahun_data = array();
        foreach ($data['laporan'] as $baris) {
            if (!empty($baris['tanggal_pesanan'])) {
                $tahun_data[] = (int) date('Y', strtotime($baris['tanggal_pesanan']));
            }
        }
        if ($tahun_data) {
            $tahun_min = min($tahun_data);
            $tahun_max = max($tahun_data);
            // Jika data hanya berasal dari satu tahun, tampilkan rentang tahun
            // laporan satu tahunan (contoh: 2027-2028).
            $data['periode'] = $tahun_min === $tahun_max
                ? $tahun_min . '-' . ($tahun_max + 1)
                : $tahun_min . '-' . $tahun_max;
        } else {
            $data['periode'] = 'Tidak ada data';
        }
        $data['grand_total'] = array_sum(array_column($data['laporan'], 'total_pesanan'));
        $this->load->view('administrator/templates/header', array('title' => 'Laporan Penjualan | PWB'));
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/laporan', $data);
        $this->load->view('administrator/templates/footer');
    }
}
