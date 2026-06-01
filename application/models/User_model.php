<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User_model
 * Mengelola data pengguna (admin & penyewa)
 */
class User_model extends CI_Model {

    protected $table = 'users';

    public function __construct() {
        parent::__construct();
    }

    // Cari user berdasarkan email
    public function get_by_email($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }

    // Cari user berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Buat user baru (registrasi)
    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role']     = 'penyewa';
        return $this->db->insert($this->table, $data);
    }

    // Update profil penyewa
    public function update($id, $data) {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    // Verifikasi password
    public function verify_password($plain, $hash) {
        return password_verify($plain, $hash);
    }

    // Hitung total pelanggan (penyewa)
    public function count_penyewa() {
        return $this->db->where('role', 'penyewa')->count_all_results($this->table);
    }
}