<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Booking_model
 * Mengelola data pemesanan (booking) sepeda
 */
class Booking_model extends CI_Model {

    protected $table    = 'bookings';
    protected $tbl_item = 'booking_items';

    // Generate kode booking unik: BK-YYYYMMDD-XXXX
    public function generate_kode() {
        do {
            $kode = 'BK-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 4));
        } while ($this->db->get_where($this->table, ['kode_booking' => $kode])->num_rows() > 0);
        return $kode;
    }

    // Buat booking baru beserta item-nya
    public function create($booking_data, $items) {
        $this->db->trans_start();

        $booking_data['kode_booking'] = $this->generate_kode();
        $this->db->insert($this->table, $booking_data);
        $booking_id = $this->db->insert_id();

        foreach ($items as $item) {
            $item['booking_id'] = $booking_id;
            $this->db->insert($this->tbl_item, $item);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }
        return $booking_id;
    }

    // Ambil semua booking (untuk admin) dengan filter
    public function get_all($filter = []) {
        $this->db->select('bookings.*, users.nama as nama_user');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = bookings.user_id', 'left');

        if (!empty($filter['status'])) {
            $this->db->where('bookings.status', $filter['status']);
        }
        if (!empty($filter['user_id'])) {
            $this->db->where('bookings.user_id', $filter['user_id']);
        }

        $this->db->order_by('bookings.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil booking berdasarkan ID (detail lengkap)
    public function get_by_id($id) {
        $this->db->select('bookings.*, users.email as email_user');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = bookings.user_id', 'left');
        $this->db->where('bookings.id', $id);
        return $this->db->get()->row();
    }

    // Ambil booking milik penyewa tertentu
    public function get_by_user($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }

    // Ambil item-item sepeda dari sebuah booking
    public function get_items($booking_id) {
        $this->db->select('booking_items.*, sepeda.nama, sepeda.tipe, sepeda.foto_utama');
        $this->db->from($this->tbl_item);
        $this->db->join('sepeda', 'sepeda.id = booking_items.sepeda_id');
        $this->db->where('booking_items.booking_id', $booking_id);
        return $this->db->get()->result();
    }

    // Update status booking
    public function update_status($id, $status) {
        return $this->db->update($this->table, ['status' => $status], ['id' => $id]);
    }

    // Hitung total booking berdasarkan status
    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    // Total semua booking
    public function count_all() {
        return $this->db->count_all($this->table);
    }

    // Pendapatan harian (berdasarkan booking_items x durasi)
    public function get_pendapatan_harian($bulan = NULL, $tahun = NULL) {
        $bulan = $bulan ?: date('m');
        $tahun = $tahun ?: date('Y');

        $this->db->select("DATE(b.created_at) as tanggal, SUM(bi.subtotal) as total");
        $this->db->from('bookings b');
        $this->db->join('booking_items bi', 'bi.booking_id = b.id');
        $this->db->where("MONTH(b.created_at)", $bulan);
        $this->db->where("YEAR(b.created_at)", $tahun);
        $this->db->where_in('b.status', ['dikonfirmasi', 'selesai']);
        $this->db->group_by('DATE(b.created_at)');
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get()->result();
    }

    // Pendapatan bulanan
    public function get_pendapatan_bulanan($tahun = NULL) {
        $tahun = $tahun ?: date('Y');

        $this->db->select("MONTH(b.created_at) as bulan, SUM(bi.subtotal) as total");
        $this->db->from('bookings b');
        $this->db->join('booking_items bi', 'bi.booking_id = b.id');
        $this->db->where("YEAR(b.created_at)", $tahun);
        $this->db->where_in('b.status', ['dikonfirmasi', 'selesai']);
        $this->db->group_by('MONTH(b.created_at)');
        $this->db->order_by('bulan', 'ASC');
        return $this->db->get()->result();
    }
}