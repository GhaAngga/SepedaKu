<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Controller
 * Mengelola login, register, logout
 */
class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    // -----------------------------------------------
    // GET /login - Tampilkan form login
    // -----------------------------------------------
    public function login() {
        // Jika sudah login, arahkan ke dashboard sesuai role
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role();
        }
        $data['title'] = 'Login - SepedaKu';
        $this->load->view('auth/login', array_merge($this->data, $data));
    }

    // -----------------------------------------------
    // POST /login/proses - Proses form login
    // -----------------------------------------------
    public function proses_login() {
        $this->form_validation->set_rules('email',    'Email',    'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('login');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $pass  = $this->input->post('password', TRUE);
        $user  = $this->User_model->get_by_email($email);

        if (!$user || !$this->User_model->verify_password($pass, $user->password)) {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('login');
            return;
        }

        // Simpan sesi
        $this->session->set_userdata([
            'user_id' => $user->id,
            'nama'    => $user->nama,
            'email'   => $user->email,
            'role'    => $user->role,
        ]);

        $this->session->set_flashdata('success', 'Selamat datang, ' . $user->nama . '!');
        $this->_redirect_by_role();
    }

    // -----------------------------------------------
    // GET /register - Tampilkan form registrasi
    // -----------------------------------------------
    public function register() {
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role();
        }
        $data['title'] = 'Daftar Akun - SepedaKu';
        $this->load->view('auth/register', array_merge($this->data, $data));
    }

    // -----------------------------------------------
    // POST /register/proses - Proses registrasi
    // -----------------------------------------------
    public function proses_register() {
        $this->form_validation->set_rules('nama',      'Nama',      'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email',     'Email',     'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('no_hp',     'No. HP',    'required|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('password',  'Password',  'required|min_length[6]');
        $this->form_validation->set_rules('konfirmasi','Konfirmasi','required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('register');
            return;
        }

        $insert = [
            'nama'  => $this->input->post('nama',  TRUE),
            'email' => $this->input->post('email', TRUE),
            'no_hp' => $this->input->post('no_hp', TRUE),
            'password' => $this->input->post('password'),
        ];

        if ($this->User_model->create($insert)) {
            $this->session->set_flashdata('success', 'Akun berhasil dibuat. Silakan login!');
            redirect('login');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat akun. Coba lagi.');
            redirect('register');
        }
    }

    // -----------------------------------------------
    // GET /logout
    // -----------------------------------------------
    public function logout() {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Anda telah logout.');
        redirect('login');
    }

    // -----------------------------------------------
    // Helper: redirect berdasarkan role
    // -----------------------------------------------
    private function _redirect_by_role() {
        $role = $this->session->userdata('role');
        if ($role === 'admin') {
            redirect('admin');
        } else {
            redirect('penyewa');
        }
    }
}