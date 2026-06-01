<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 * Base controller — semua controller mewarisi class ini.
 * Menyediakan helper: cek login, cek role, load view dengan template.
 */
class MY_Controller extends CI_Controller {

    protected $data = []; // Data global yang dikirim ke view

    public function __construct() {
        parent::__construct();
        // Load semua model yang sering dipakai
        $this->load->model(['User_model', 'Sepeda_model', 'Booking_model', 'Payment_model', 'Testimoni_model']);
        // Data global untuk semua view
        $this->data['user_session'] = $this->session->userdata();
        $this->data['base_url']     = base_url();
    }

    // --------------------------------------------------
    // Cek apakah user sudah login
    // --------------------------------------------------
    protected function cek_login() {
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login');
        }
    }

    // --------------------------------------------------
    // Cek apakah user adalah admin
    // --------------------------------------------------
    protected function cek_admin() {
        $this->cek_login();
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('penyewa');
        }
    }

    // --------------------------------------------------
    // Cek apakah user adalah penyewa
    // --------------------------------------------------
    protected function cek_penyewa() {
        $this->cek_login();
        if ($this->session->userdata('role') !== 'penyewa') {
            redirect('admin');
        }
    }

    // --------------------------------------------------
    // Load view dengan template (header + footer)
    // Template: 'public', 'penyewa', 'admin'
    // --------------------------------------------------
    protected function render($view, $data = [], $template = 'public') {
        $data = array_merge($this->data, $data);
        $data['content_view'] = $view; // dipakai template untuk include konten

        $this->load->view("templates/{$template}_header", $data);
        $this->load->view($view, $data);
        $this->load->view("templates/{$template}_footer", $data);
    }

    // --------------------------------------------------
    // Format Rupiah
    // --------------------------------------------------
    protected function rupiah($angka) {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    // --------------------------------------------------
    // Upload file gambar/dokumen
    // --------------------------------------------------
    protected function upload_file($field_name, $upload_path = 'uploads/payments/', $allowed = 'jpg|jpeg|png|pdf') {
        $config = [
            'upload_path'   => FCPATH . $upload_path,
            'allowed_types' => $allowed,
            'max_size'      => 2048, // 2MB
            'encrypt_name'  => TRUE,
        ];
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return ['success' => FALSE, 'error' => $this->upload->display_errors('', '')];
        }
        $info = $this->upload->data();
        return ['success' => TRUE, 'filename' => $info['file_name']];
    }
}