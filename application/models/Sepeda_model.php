<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Sepeda_model
 * Mengelola data katalog sepeda
 */
class Sepeda_model extends CI_Model {

    protected $table = 'sepeda';

    // Ambil semua sepeda dengan filter opsional
    public function get_all($filter = []) {
        $this->db->from($this->table);

        if (!empty($filter['tipe'])) {
            $this->db->where('tipe', $filter['tipe']);
        }
        if (!empty($filter['status'])) {
            $this->db->where('status', $filter['status']);
        }
        if (!empty($filter['harga_max'])) {
            $this->db->where('harga_hari <=', $filter['harga_max']);
        }
        if (!empty($filter['harga_min'])) {
            $this->db->where('harga_hari >=', $filter['harga_min']);
        }
        if (!empty($filter['keyword'])) {
            $this->db->like('nama', $filter['keyword']);
        }

        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result();
    }

    // Ambil 1 sepeda berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Tambah sepeda baru
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    // Update data sepeda
    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    // Hapus sepeda
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    // Update status sepeda
    public function update_status($id, $status) {
        return $this->db->update($this->table, ['status' => $status], ['id' => $id]);
    }

    // Hitung total sepeda
    public function count_all() {
        return $this->db->count_all($this->table);
    }

    // Hitung sepeda tersedia
    public function count_tersedia() {
        return $this->db->where('status', 'tersedia')->count_all_results($this->table);
    }

    // Sepeda paling banyak disewa (join booking_items)
    public function get_terlaris($limit = 5) {
        $this->db->select('sepeda.id, sepeda.nama, sepeda.tipe, COUNT(booking_items.id) as total_sewa');
        $this->db->from($this->table);
        $this->db->join('booking_items', 'booking_items.sepeda_id = sepeda.id', 'left');
        $this->db->group_by('sepeda.id');
        $this->db->order_by('total_sewa', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}