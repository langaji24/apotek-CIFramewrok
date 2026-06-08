<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    protected $table_header = 'transaksi';
    protected $table_items = 'transaksi_items';

    public function get_all()
    {
        $this->db->select('t.* , u.name as member_name');
        $this->db->from($this->table_header . ' t');
        $this->db->join('user u', 't.user_id = u.id', 'left');
        $this->db->order_by('t.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get($id)
    {
        return $this->db->get_where($this->table_header, ['id' => $id])->row_array();
    }

    public function get_items($transaksi_id)
    {
        $this->db->select('ti.*, o.nama as obat_nama, o.harga as obat_harga');
        $this->db->from($this->table_items . ' ti');
        $this->db->join('obat o', 'ti.obat_id = o.id', 'left');
        $this->db->where('ti.transaksi_id', $transaksi_id);
        return $this->db->get()->result_array();
    }

    public function insert_transaction($header, $items)
    {
        $this->db->trans_begin();
        $this->db->insert($this->table_header, $header);
        $trans_id = $this->db->insert_id();

        foreach ($items as $it) {
            $it['transaksi_id'] = $trans_id;
            $this->db->insert($this->table_items, $it);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return $trans_id;
        }
    }

    public function insert($data)
    {
        $this->db->insert($this->table_header, $data);
        return $this->db->insert_id();
    }
}
