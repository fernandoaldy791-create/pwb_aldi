
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekspedisi2422500068_model extends CI_Model
{
    private $table = 'ekspedisi2422500068';

    public function get_all()
    {
        return $this->db
            ->order_by('id_ekspedisi068', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function get_active()
    {
        return $this->db
            ->where('status068', 'Aktif')
            ->order_by('nama_ekspedisi068', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where($this->table, array(
                'id_ekspedisi068' => (int) $id
            ))
            ->row_array();
    }

    public function get_by_name($name)
    {
        return $this->db
            ->get_where($this->table, array('nama_ekspedisi068' => trim($name)))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id_ekspedisi068', (int) $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id_ekspedisi068', (int) $id)
            ->delete($this->table);
    }

    public function count_ekspedisi2422500068($id)
    {
        $ekspedisi = $this->get_by_id($id);
        if (!$ekspedisi || !$this->db->table_exists('pengiriman')) {
            return 0;
        }
        return (int) $this->db
            ->where('ekspedisi', $ekspedisi['nama_ekspedisi068'])
            ->count_all_results('pengiriman');
    }
}
