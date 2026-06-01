<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'SepedaKu Admin' ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>

<div class="layout-sidebar">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div style="display:flex;flex-direction:column;height:100%;">
      <!-- Logo -->
      <div class="sidebar-header">
        <div class="sidebar-logo">🚲 Sepeda<span>Ku</span></div>
        <div class="sidebar-subtitle">Panel Admin</div>
      </div>

      <!-- Nav -->
      <nav class="sidebar-nav" style="flex:1;">
        <div class="sidebar-section">Utama</div>
        <a href="<?= base_url('admin') ?>" class="<?= uri_string() === 'admin' ? 'active' : '' ?>">
          <span class="icon">📊</span> Dashboard
        </a>

        <div class="sidebar-section">Manajemen</div>
        <a href="<?= base_url('admin/sepeda') ?>" class="<?= strpos(uri_string(),'admin/sepeda') !== false ? 'active' : '' ?>">
          <span class="icon">🚲</span> Manajemen Sepeda
        </a>
        <a href="<?= base_url('admin/booking') ?>" class="<?= strpos(uri_string(),'admin/booking') !== false ? 'active' : '' ?>">
          <span class="icon">📋</span> Manajemen Booking
        </a>
        <a href="<?= base_url('admin/payment') ?>" class="<?= strpos(uri_string(),'admin/payment') !== false ? 'active' : '' ?>">
          <span class="icon">💳</span> Manajemen Pembayaran
        </a>

        <div class="sidebar-section">Laporan</div>
        <a href="<?= base_url('admin/laporan') ?>" class="<?= strpos(uri_string(),'admin/laporan') !== false ? 'active' : '' ?>">
          <span class="icon">📈</span> Laporan & Analitik
        </a>
        <a href="<?= base_url('admin/testimoni') ?>" class="<?= strpos(uri_string(),'admin/testimoni') !== false ? 'active' : '' ?>">
          <span class="icon">⭐</span> Testimoni
        </a>

        <div class="sidebar-section">Lainnya</div>
        <a href="<?= base_url() ?>" target="_blank">
          <span class="icon">🌐</span> Lihat Website
        </a>
        <a href="<?= base_url('logout') ?>">
          <span class="icon">🚪</span> Logout
        </a>
      </nav>

      <!-- User Info -->
      <div class="sidebar-user">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:36px;height:36px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;">
            <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
          </div>
          <div>
            <div class="name"><?= $this->session->userdata('nama') ?></div>
            <div class="role">Administrator</div>
          </div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Overlay untuk mobile -->
  <div class="sidebar-overlay" id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:998;"></div>

  <!-- MAIN -->
  <div class="main-content">
    <!-- Topbar mobile -->
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
      <button class="sidebar-toggle" style="background:var(--white);border:1px solid var(--gray-lt);border-radius:8px;padding:8px 12px;cursor:pointer;font-size:1.1rem;display:none;" id="sidebarToggle">☰</button>
      <div style="flex:1;">
        <h2 style="font-size:1.2rem;color:var(--dark);"><?= isset($title) ? explode(' - ', $title)[0] : 'Dashboard' ?></h2>
      </div>
      <a href="<?= base_url() ?>" style="font-size:.82rem;color:var(--gray);">← Website</a>
    </div>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">✅ <?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger">⚠️ <?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>