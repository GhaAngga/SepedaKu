<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| ROUTES - SepedaKu
|--------------------------------------------------------------------------
*/

// Halaman Utama (publik)
$route['default_controller']  = 'Home';
$route['404_override']        = '';
$route['translate_uri_dashes']= FALSE;

// Auth
$route['login']               = 'Auth/login';
$route['login/proses']        = 'Auth/proses_login';
$route['register']            = 'Auth/register';
$route['register/proses']     = 'Auth/proses_register';
$route['logout']              = 'Auth/logout';

// Publik
$route['katalog']             = 'Home/katalog';
$route['sepeda/(:num)']       = 'Home/detail/$1';
$route['booking']             = 'Home/booking';
$route['booking/proses']      = 'Home/proses_booking';
$route['keranjang']           = 'Home/keranjang';
$route['payment/(:num)']      = 'Home/payment/$1';
$route['payment/upload/(:num)'] = 'Home/upload_bukti/$1';

// Penyewa
$route['penyewa']             = 'Penyewa/dashboard';
$route['penyewa/riwayat']     = 'Penyewa/riwayat';
$route['penyewa/profil']      = 'Penyewa/profil';
$route['penyewa/profil/update'] = 'Penyewa/update_profil';
$route['penyewa/invoice/(:num)'] = 'Penyewa/invoice/$1';

// Admin
$route['admin']               = 'Admin/dashboard';
$route['admin/sepeda']        = 'Admin/sepeda';
$route['admin/sepeda/tambah'] = 'Admin/tambah_sepeda';
$route['admin/sepeda/simpan'] = 'Admin/simpan_sepeda';
$route['admin/sepeda/edit/(:num)'] = 'Admin/edit_sepeda/$1';
$route['admin/sepeda/update/(:num)'] = 'Admin/update_sepeda/$1';
$route['admin/sepeda/hapus/(:num)'] = 'Admin/hapus_sepeda/$1';
$route['admin/booking']       = 'Admin/booking';
$route['admin/booking/status/(:num)/(:any)'] = 'Admin/ubah_status_booking/$1/$2';
$route['admin/payment']       = 'Admin/payment';
$route['admin/payment/verifikasi/(:num)/(:any)'] = 'Admin/verifikasi_payment/$1/$2';
$route['admin/laporan']       = 'Admin/laporan';
$route['admin/testimoni']     = 'Admin/testimoni';