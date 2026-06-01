<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Penyewa Controller
 * Halaman dashboard untuk penyewa (user yang sudah login)
 */
class Penyewa extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_penyewa();
    }

    // -----------------------------------------------
    // GET /penyewa - Dashboard Penyewa
    // -----------------------------------------------
    public function dashboard() {
        $uid = $this->session->userdata('user_id');
        $bookings = $this->Booking_model->get_by_user($uid);

        $data['title']      = 'Dashboard - SepedaKu';
        $data['bookings']   = $bookings;
        $data['total']      = count($bookings);
        $data['aktif']      = count(array_filter($bookings, fn($b) => $b->status === 'dikonfirmasi'));
        $data['selesai']    = count(array_filter($bookings, fn($b) => $b->status === 'selesai'));
        $data['menunggu']   = count(array_filter($bookings, fn($b) => $b->status === 'menunggu'));

        $this->render('penyewa/dashboard', $data, 'penyewa');
    }

    // -----------------------------------------------
    // GET /penyewa/riwayat - Riwayat Booking
    // -----------------------------------------------
    public function riwayat() {
        $uid      = $this->session->userdata('user_id');
        $status   = $this->input->get('status');
        $bookings = $this->Booking_model->get_by_user($uid);

        if ($status) {
            $bookings = array_filter($bookings, fn($b) => $b->status === $status);
        }

        $data['title']    = 'Riwayat Sewa - SepedaKu';
        $data['bookings'] = $bookings;
        $data['status_filter'] = $status;
        $this->render('penyewa/riwayat', $data, 'penyewa');
    }

    // -----------------------------------------------
    // GET /penyewa/profil - Profil Penyewa
    // -----------------------------------------------
    public function profil() {
        $uid  = $this->session->userdata('user_id');
        $user = $this->User_model->get_by_id($uid);

        $data['title'] = 'Profil Saya - SepedaKu';
        $data['user']  = $user;
        $this->render('penyewa/profil', $data, 'penyewa');
    }

    // -----------------------------------------------
    // POST /penyewa/profil/update - Update Profil
    // -----------------------------------------------
    public function update_profil() {
        $uid = $this->session->userdata('user_id');
        $this->form_validation->set_rules('nama',  'Nama',  'required|min_length[3]');
        $this->form_validation->set_rules('no_hp', 'No HP', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('penyewa/profil');
            return;
        }

        $update = [
            'nama'   => $this->input->post('nama', TRUE),
            'no_hp'  => $this->input->post('no_hp', TRUE),
            'alamat' => $this->input->post('alamat', TRUE),
        ];

        $password = $this->input->post('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
                redirect('penyewa/profil');
                return;
            }
            $update['password'] = $password;
        }

        $this->User_model->update($uid, $update);
        // Update session nama
        $this->session->set_userdata('nama', $update['nama']);
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
        redirect('penyewa/profil');
    }

    // -----------------------------------------------
    // GET /penyewa/invoice/:id - Cetak Invoice PDF
    // -----------------------------------------------
    public function invoice($booking_id) {
        $uid     = $this->session->userdata('user_id');
        $booking = $this->Booking_model->get_by_id($booking_id);

        // Keamanan: hanya bisa lihat booking sendiri
        if (!$booking || $booking->user_id != $uid) {
            show_error('Akses ditolak', 403);
            return;
        }

        $items   = $this->Booking_model->get_items($booking_id);
        $payment = $this->Payment_model->get_by_booking($booking_id);
        $total   = array_sum(array_column($items, 'subtotal'));

        $data['title']   = 'Invoice #' . $booking->kode_booking;
        $data['booking'] = $booking;
        $data['items']   = $items;
        $data['payment'] = $payment;
        $data['total']   = $total;

        // Tampil versi print-friendly (tanpa template header/footer)
        $this->load->view('penyewa/invoice', $data);
    }
}