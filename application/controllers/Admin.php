<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Controller
 * Panel administrasi: sepeda, booking, payment, laporan, testimoni
 */
class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->cek_admin();
    }

    // -----------------------------------------------
    // GET /admin - Dashboard Admin
    // -----------------------------------------------
    public function dashboard() {
        $data['title']           = 'Dashboard Admin - SepedaKu';
        $data['total_sepeda']    = $this->Sepeda_model->count_all();
        $data['sepeda_tersedia'] = $this->Sepeda_model->count_tersedia();
        $data['total_booking']   = $this->Booking_model->count_all();
        $data['booking_menunggu']= $this->Booking_model->count_by_status('menunggu');
        $data['total_pelanggan'] = $this->User_model->count_penyewa();
        $data['total_pendapatan']= $this->Payment_model->total_pendapatan();
        $data['pay_menunggu']    = $this->Payment_model->count_menunggu();
        $data['sepeda_terlaris'] = $this->Sepeda_model->get_terlaris(5);
        $data['booking_terbaru'] = $this->Booking_model->get_all();
        // Ambil 5 terbaru saja
        $data['booking_terbaru'] = array_slice($data['booking_terbaru'], 0, 5);

        // Data chart bulanan
        $pendapatan_bulanan = $this->Booking_model->get_pendapatan_bulanan();
        $chart_labels = [];
        $chart_data   = [];
        $bulan_nama   = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        foreach ($pendapatan_bulanan as $p) {
            $chart_labels[] = $bulan_nama[$p->bulan - 1];
            $chart_data[]   = $p->total;
        }
        $data['chart_labels'] = json_encode($chart_labels);
        $data['chart_data']   = json_encode($chart_data);

        $this->render('admin/dashboard', $data, 'admin');
    }

    // ===============================================
    // MANAJEMEN SEPEDA
    // ===============================================

    public function sepeda()
{
    $data['title'] = 'Manajemen Sepeda - Admin';
    $data['sepeda'] = $this->Sepeda_model->get_all();

    $this->render('admin/sepeda/index', $data, 'admin');
}

    public function tambah_sepeda() {
        $data['title'] = 'Tambah Sepeda - Admin';
        $this->render('admin/sepeda/form', $data, 'admin');
    }

    public function simpan_sepeda() {
        $this->form_validation->set_rules('nama',       'Nama Sepeda',  'required');
        $this->form_validation->set_rules('tipe',       'Tipe',         'required');
        $this->form_validation->set_rules('harga_jam',  'Harga/Jam',    'required|numeric');
        $this->form_validation->set_rules('harga_hari', 'Harga/Hari',   'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/sepeda/tambah');
            return;
        }

        $fasilitas = $this->input->post('fasilitas');

        $data = [
            'nama'          => $this->input->post('nama', TRUE),
            'tipe'          => $this->input->post('tipe', TRUE),
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
            'ukuran_frame'  => $this->input->post('ukuran_frame', TRUE),
            'berat_max'     => $this->input->post('berat_max', TRUE),
            'jumlah_gear'   => $this->input->post('jumlah_gear', TRUE),
            'kondisi'       => $this->input->post('kondisi', TRUE),
            'harga_jam'     => $this->input->post('harga_jam', TRUE),
            'harga_hari'    => $this->input->post('harga_hari', TRUE),
            'harga_minggu'  => $this->input->post('harga_minggu', TRUE) ?: 0,
            'fasilitas'     => $fasilitas ? implode(',', $fasilitas) : '',
            'status'        => $this->input->post('status', TRUE) ?: 'tersedia',
        ];

        // Upload foto utama
        if (!empty($_FILES['foto_utama']['name'])) {
            $up = $this->upload_file('foto_utama', 'uploads/sepeda/', 'jpg|jpeg|png|webp');
            if ($up['success']) $data['foto_utama'] = $up['filename'];
        }

        if ($this->Sepeda_model->create($data)) {
            $this->session->set_flashdata('success', 'Sepeda berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan sepeda.');
        }
        redirect('admin/sepeda');
    }

    public function edit_sepeda($id) {
        $sepeda = $this->Sepeda_model->get_by_id($id);
        if (!$sepeda) { show_404(); return; }

        $data['title']  = 'Edit Sepeda - Admin';
        $data['sepeda'] = $sepeda;
        $data['edit']   = TRUE;
        $this->render('admin/sepeda/form', $data, 'admin');
    }

    public function update_sepeda($id) {
        $this->form_validation->set_rules('nama',       'Nama Sepeda', 'required');
        $this->form_validation->set_rules('harga_hari', 'Harga/Hari',  'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/sepeda/edit/' . $id);
            return;
        }

        $fasilitas = $this->input->post('fasilitas');
        $data = [
            'nama'         => $this->input->post('nama', TRUE),
            'tipe'         => $this->input->post('tipe', TRUE),
            'deskripsi'    => $this->input->post('deskripsi', TRUE),
            'ukuran_frame' => $this->input->post('ukuran_frame', TRUE),
            'berat_max'    => $this->input->post('berat_max', TRUE),
            'jumlah_gear'  => $this->input->post('jumlah_gear', TRUE),
            'kondisi'      => $this->input->post('kondisi', TRUE),
            'harga_jam'    => $this->input->post('harga_jam', TRUE),
            'harga_hari'   => $this->input->post('harga_hari', TRUE),
            'harga_minggu' => $this->input->post('harga_minggu', TRUE) ?: 0,
            'fasilitas'    => $fasilitas ? implode(',', $fasilitas) : '',
            'status'       => $this->input->post('status', TRUE),
        ];

        if (!empty($_FILES['foto_utama']['name'])) {
            $up = $this->upload_file('foto_utama', 'uploads/sepeda/', 'jpg|jpeg|png|webp');
            if ($up['success']) $data['foto_utama'] = $up['filename'];
        }

        $this->Sepeda_model->update($id, $data);
        $this->session->set_flashdata('success', 'Sepeda berhasil diperbarui.');
        redirect('admin/sepeda');
    }

    public function hapus_sepeda($id) {
        $this->Sepeda_model->delete($id);
        $this->session->set_flashdata('success', 'Sepeda berhasil dihapus.');
        redirect('admin/sepeda');
    }

    // ===============================================
    // MANAJEMEN BOOKING
    // ===============================================

    public function booking() {
        $filter = ['status' => $this->input->get('status')];
        $data['title']   = 'Manajemen Booking - Admin';
        $data['bookings']= $this->Booking_model->get_all($filter);
        $data['filter']  = $filter;
        $this->render('admin/booking/index', $data, 'admin');
    }

    public function ubah_status_booking($id, $status) {
        $allowed = ['dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'];
        if (!in_array($status, $allowed)) {
            $this->session->set_flashdata('error', 'Status tidak valid.');
            redirect('admin/booking');
            return;
        }
        $this->Booking_model->update_status($id, $status);
        $this->session->set_flashdata('success', 'Status booking diperbarui.');
        redirect('admin/booking');
    }

    // ===============================================
    // MANAJEMEN PEMBAYARAN
    // ===============================================

    public function payment() {
        $filter = ['status' => $this->input->get('status')];
        $data['title']    = 'Manajemen Pembayaran - Admin';
        $data['payments'] = $this->Payment_model->get_all($filter);
        $this->render('admin/payment/index', $data, 'admin'); 
    }

    public function verifikasi_payment($id, $status) {
        $allowed = ['terverifikasi', 'ditolak'];
        if (!in_array($status, $allowed)) {
            redirect('admin/payment');
            return;
        }
        $catatan = $this->input->get('catatan', TRUE);
        $this->Payment_model->update_status($id, $status, $catatan);
        // Jika terverifikasi, konfirmasi booking-nya juga
        if ($status === 'terverifikasi') {
            $payment = $this->Payment_model->get_by_id($id);
            if ($payment) {
                $this->Booking_model->update_status($payment->booking_id, 'dikonfirmasi');
            }
        }
        $this->session->set_flashdata('success', 'Status pembayaran diperbarui.');
        redirect('admin/payment');
    }

    // ===============================================
    // LAPORAN & ANALITIK
    // ===============================================

    public function laporan() {
        $tahun  = $this->input->get('tahun') ?: date('Y');
        $bulan  = $this->input->get('bulan') ?: date('m');

        $pendapatan_harian  = $this->Booking_model->get_pendapatan_harian($bulan, $tahun);
        $pendapatan_bulanan = $this->Booking_model->get_pendapatan_bulanan($tahun);
        $terlaris           = $this->Sepeda_model->get_terlaris(10);

        $bulan_nama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];

        // Chart harian
        $daily_labels = [];
        $daily_data   = [];
        foreach ($pendapatan_harian as $p) {
            $daily_labels[] = date('d', strtotime($p->tanggal));
            $daily_data[]   = (int) $p->total;
        }

        // Chart bulanan
        $monthly_labels = [];
        $monthly_data   = [];
        foreach ($pendapatan_bulanan as $p) {
            $monthly_labels[] = $bulan_nama[$p->bulan - 1];
            $monthly_data[]   = (int) $p->total;
        }

        $data['title']           = 'Laporan - Admin';
        $data['terlaris']        = $terlaris;
        $data['total_pendapatan']= $this->Payment_model->total_pendapatan();
        $data['total_pelanggan'] = $this->User_model->count_penyewa();
        $data['total_booking']   = $this->Booking_model->count_all();
        $data['daily_labels']    = json_encode($daily_labels);
        $data['daily_data']      = json_encode($daily_data);
        $data['monthly_labels']  = json_encode($monthly_labels);
        $data['monthly_data']    = json_encode($monthly_data);
        $data['tahun']           = $tahun;
        $data['bulan']           = $bulan;

        $this->render('admin/laporan', $data, 'admin');
    }

    // ===============================================
    // MANAJEMEN TESTIMONI
    // ===============================================

    public function testimoni() {
        $data['title']     = 'Testimoni - Admin';
        $data['testimoni'] = $this->Testimoni_model->get_all();
        $this->render('admin/testimoni', $data, 'admin');
    }
}