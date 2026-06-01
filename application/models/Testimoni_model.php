<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimoni_model extends CI_Model {

    protected $table = 'testimoni';

    public function get_tampil($limit = 10) {
        $this->db->where('is_show', 1);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }

    public function get_all() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function toggle_tampil($id) {
        $row = $this->db->get_where($this->table, ['id' => $id])->row();
        if ($row) {
            $new = $row->tampil ? 0 : 1;
            $this->db->update($this->table, ['tampil' => $new], ['id' => $id]);
        }
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}