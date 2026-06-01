<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Payment_model
 * Mengelola data pembayaran
 */
class Payment_model extends CI_Model {

    protected $table = 'payments';

    // Simpan data pembayaran baru
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    // Ambil pembayaran berdasarkan booking_id
    public function get_by_booking($booking_id) {
        return $this->db->get_where($this->table, ['booking_id' => $booking_id])->row();
    }

    // Ambil semua pembayaran (untuk admin)
    public function get_all($filter = []) {
        $this->db->select('payments.*, bookings.kode_booking, bookings.nama_penyewa, bookings.no_whatsapp');
        $this->db->from($this->table);
        $this->db->join('bookings', 'bookings.id = payments.booking_id');

        if (!empty($filter['status'])) {
            $this->db->where('payments.status', $filter['status']);
        }
        if (!empty($filter['metode'])) {
            $this->db->where('payments.metode', $filter['metode']);
        }

        $this->db->order_by('payments.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Update status pembayaran
    public function update_status($id, $status, $catatan = '') {
        return $this->db->update($this->table,
            ['status' => $status, 'catatan_admin' => $catatan],
            ['id' => $id]
        );
    }

    // Ambil payment berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Hitung total pendapatan terverifikasi
    public function total_pendapatan() {
        $this->db->select_sum('jumlah');
        $this->db->where('status', 'terverifikasi');
        $result = $this->db->get($this->table)->row();
        return $result ? $result->jumlah : 0;
    }

    // Hitung payment menunggu verifikasi
    public function count_menunggu() {
        return $this->db->where('status', 'menunggu')->count_all_results($this->table);
    }
}