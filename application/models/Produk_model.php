
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $_table = "produk";

    // Mengambil semua produk dan jumlah produk terjual
    public function get_all()
    {
        $this->db->select("
            produk.id_produk,
            produk.nama AS pd_nama,
            produk.stok,
            produk.deskripsi,
            produk.harga,
            kategori.nama AS kt_nama,

            COALESCE(
                (
                    SELECT SUM(pp.jumlah)
                    FROM pesanan_produk pp
                    WHERE pp.produk_id = produk.id_produk
                ),
                0
            ) AS terjual
        ", false);

        $this->db->from($this->_table);

        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.kategori_id'
        );

        $query = $this->db->get();

        return $query->result_array();
    }

    // Menambahkan produk
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);

        return $this->db->insert_id();
    }

    // Mengambil produk berdasarkan ID
    public function get_by_id($id)
    {
        $this->db->where('id_produk', $id);

        $query = $this->db->get($this->_table);

        return $query->row_array();
    }

    // Mengubah produk
    public function ubah($data, $id)
    {
        $this->db->where('id_produk', $id);

        return $this->db->update($this->_table, $data);
    }

    // Menghapus produk
    public function hapus($id)
    {
        return $this->db->delete(
            $this->_table,
            array('id_produk' => $id)
        );
    }
}
