<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Home Controller
 * Mengelola halaman publik: beranda, katalog, detail, booking, payment
 */
class Home extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    // -----------------------------------------------
    // GET / - Halaman Beranda
    // -----------------------------------------------
    public function index() {
        $data['title']      = 'SepedaKu - Sewa Sepeda Mudah & Terjangkau';
        $data['sepeda']     = $this->Sepeda_model->get_all(['status' => 'tersedia']);
        $data['testimoni']  = $this->Testimoni_model->get_tampil(6);
        $this->render('public/beranda', $data, 'public');
    }

    // -----------------------------------------------
    // GET /katalog - Halaman Katalog Sepeda
    // -----------------------------------------------
    public function katalog() {
        $filter = [
            'tipe'      => $this->input->get('tipe'),
            'status'    => $this->input->get('status'),
            'harga_min' => $this->input->get('harga_min'),
            'harga_max' => $this->input->get('harga_max'),
            'keyword'   => $this->input->get('keyword'),
        ];

        $data['title']   = 'Katalog Sepeda - SepedaKu';
        $data['sepeda']  = $this->Sepeda_model->get_all($filter);
        $data['filter']  = $filter;
        $this->render('public/katalog', $data, 'public');
    }

    // -----------------------------------------------
    // GET /sepeda/:id - Detail Sepeda
    // -----------------------------------------------
    public function detail($id) {
        $sepeda = $this->Sepeda_model->get_by_id($id);
        if (!$sepeda) {
            show_404();
            return;
        }
        $data['title']  = $sepeda->nama . ' - SepedaKu';
        $data['sepeda'] = $sepeda;
        $this->render('public/detail_sepeda', $data, 'public');
    }

    // -----------------------------------------------
    // GET /booking - Form Pemesanan
    // -----------------------------------------------
    public function booking() {
        $data['title']  = 'Pesan Sepeda - SepedaKu';
        $data['sepeda'] = $this->Sepeda_model->get_all(['status' => 'tersedia']);
        // Jika ada sepeda yang dipilih dari halaman detail
        $data['selected_id'] = $this->input->get('sepeda_id');
        $this->render('public/booking', $data, 'public');
    }

    // -----------------------------------------------
    // POST /booking/proses - Proses Booking
    // -----------------------------------------------
    public function proses_booking() {
        $this->form_validation->set_rules('nama_penyewa',    'Nama',           'required');
        $this->form_validation->set_rules('no_whatsapp',     'No. WhatsApp',   'required|min_length[10]');
        $this->form_validation->set_rules('alamat',          'Alamat',         'required');
        $this->form_validation->set_rules('tanggal_sewa',    'Tanggal Sewa',   'required');
        $this->form_validation->set_rules('tanggal_kembali', 'Tanggal Kembali','required');
        $this->form_validation->set_rules('sepeda_ids[]',    'Sepeda',         'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('booking');
            return;
        }

        $tgl_sewa    = $this->input->post('tanggal_sewa');
        $tgl_kembali = $this->input->post('tanggal_kembali');
        $durasi      = max(1, (int) ((strtotime($tgl_kembali) - strtotime($tgl_sewa)) / 86400));
        $sepeda_ids  = $this->input->post('sepeda_ids');

        // Hitung item & total
        $items = [];
        foreach ($sepeda_ids as $sid) {
            $sp = $this->Sepeda_model->get_by_id($sid);
            if (!$sp || $sp->status !== 'tersedia') continue;
            $items[] = [
                'sepeda_id' => $sid,
                'harga'     => $sp->harga_hari,
                'subtotal'  => $sp->harga_hari * $durasi,
            ];
        }

        if (empty($items)) {
            $this->session->set_flashdata('error', 'Tidak ada sepeda valid yang dipilih.');
            redirect('booking');
            return;
        }

        $booking_data = [
            'user_id'         => $this->session->userdata('user_id') ?: NULL,
            'nama_penyewa'    => $this->input->post('nama_penyewa', TRUE),
            'no_whatsapp'     => $this->input->post('no_whatsapp', TRUE),
            'alamat'          => $this->input->post('alamat', TRUE),
            'tanggal_sewa'    => $tgl_sewa,
            'tanggal_kembali' => $tgl_kembali,
            'durasi_hari'     => $durasi,
            'catatan'         => $this->input->post('catatan', TRUE),
            'status'          => 'menunggu',
        ];

        $booking_id = $this->Booking_model->create($booking_data, $items);

        if ($booking_id) {
            $this->session->set_flashdata('success', 'Booking berhasil! Silakan lakukan pembayaran.');
            redirect('payment/' . $booking_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat booking. Coba lagi.');
            redirect('booking');
        }
    }

    // -----------------------------------------------
    // GET /payment/:id - Halaman Pembayaran
    // -----------------------------------------------
    public function payment($booking_id) {
        $booking = $this->Booking_model->get_by_id($booking_id);
        if (!$booking) { show_404(); return; }

        $items   = $this->Booking_model->get_items($booking_id);
        $total   = array_sum(array_column($items, 'subtotal'));

        $data['title']   = 'Pembayaran - SepedaKu';
        $data['booking'] = $booking;
        $data['items']   = $items;
        $data['total']   = $total;
        $this->render('public/payment', $data, 'public');
    }

    // -----------------------------------------------
    // POST /payment/upload/:id - Upload Bukti Bayar
    // -----------------------------------------------
    public function upload_bukti($booking_id) {
        $booking = $this->Booking_model->get_by_id($booking_id);
        if (!$booking) { show_404(); return; }

        // Cek apakah sudah ada payment
        $existing = $this->Payment_model->get_by_booking($booking_id);
        if ($existing && $existing->status === 'terverifikasi') {
            $this->session->set_flashdata('info', 'Pembayaran sudah terverifikasi.');
            redirect('payment/' . $booking_id);
            return;
        }

        $metode = $this->input->post('metode', TRUE);
        $items  = $this->Booking_model->get_items($booking_id);
        $total  = array_sum(array_column($items, 'subtotal'));

        $pay_data = [
            'booking_id' => $booking_id,
            'metode'     => $metode,
            'jumlah'     => $total,
            'status'     => 'menunggu',
        ];

        // Upload bukti jika ada file
        if (!empty($_FILES['bukti_file']['name'])) {
            $upload = $this->upload_file('bukti_file', 'uploads/payments/');
            if (!$upload['success']) {
                $this->session->set_flashdata('error', 'Gagal upload: ' . $upload['error']);
                redirect('payment/' . $booking_id);
                return;
            }
            $pay_data['bukti_file'] = $upload['filename'];
        }

        $this->Payment_model->create($pay_data);
        $this->session->set_flashdata('success', 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi admin.');

        if ($this->session->userdata('user_id')) {
            redirect('penyewa/riwayat');
        } else {
            redirect('');
        }
    }

    // -----------------------------------------------
    // GET /keranjang - Halaman Keranjang (JS-based)
    // -----------------------------------------------
    public function keranjang() {
        $data['title']  = 'Keranjang Sewa - SepedaKu';
        $data['sepeda'] = $this->Sepeda_model->get_all(['status' => 'tersedia']);
        $this->render('public/keranjang', $data, 'public');
    }
}