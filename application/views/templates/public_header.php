<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'SepedaKu' ?></title>
  <meta name="description" content="SepedaKu - Sewa sepeda mudah, murah, dan terpercaya.">
  <!-- CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
  <!-- Chart.js (untuk halaman laporan, dimuat global) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container">
    <!-- Logo -->
    <a href="<?= base_url() ?>" class="navbar-brand">
      🚲 Sepeda<span>Ku</span>
    </a>

    <!-- Menu Navigasi -->
    <ul class="navbar-menu" id="navMenu">
      <li><a href="<?= base_url() ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">Beranda</a></li>
      <li><a href="<?= base_url('katalog') ?>" class="<?= strpos(uri_string(),'katalog') !== false ? 'active' : '' ?>">Katalog</a></li>
      <li><a href="<?= base_url('booking') ?>" class="<?= strpos(uri_string(),'booking') !== false ? 'active' : '' ?>">Pesan Sekarang</a></li>
      <div class="navbar-actions">

          <a href="<?= base_url('keranjang') ?>" class="cart-btn">
            🛒
            <span class="cart-badge">
                <?= isset($cart_count) ? $cart_count : 0 ?>
            </span>
          </a>

          <?php if ($this->session->userdata('user_id')): ?>
          <?php else: ?>
          <?php endif; ?>

      </div>
    </ul>

    <!-- Aksi -->
    <div class="navbar-actions">
      <?php if ($this->session->userdata('user_id')): ?>
        <?php if ($this->session->userdata('role') === 'admin'): ?>
          <a href="<?= base_url('admin') ?>" class="btn btn-primary btn-sm">⚙️ Admin Panel</a>
        <?php else: ?>
          <a href="<?= base_url('penyewa') ?>" class="btn btn-primary btn-sm">👤 Akun Saya</a>
        <?php endif; ?>
        <a href="<?= base_url('logout') ?>" class="btn btn-outline btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>"    class="btn btn-outline btn-sm">Login</a>
        <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm">Daftar</a>
      <?php endif; ?>
    </div>

    <!-- Hamburger -->
    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- FLASH MESSAGES -->
<div class="container mt-2">
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">✅ <?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">⚠️ <?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('info')): ?>
    <div class="alert alert-info">ℹ️ <?= $this->session->flashdata('info') ?></div>
  <?php endif; ?>
</div>

<!-- KONTEN HALAMAN (dirender oleh view masing-masing) -->