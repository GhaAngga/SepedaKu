<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'SepedaKu' ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
</head>
<body>

<div class="layout-sidebar">
  <!-- SIDEBAR PENYEWA -->
  <aside class="sidebar" id="sidebar">
    <div style="display:flex;flex-direction:column;height:100%;">
      <div class="sidebar-header">
        <div class="sidebar-logo">🚲 Sepeda<span>Ku</span></div>
        <div class="sidebar-subtitle">Area Penyewa</div>
      </div>

      <nav class="sidebar-nav" style="flex:1;">
        <div class="sidebar-section">Menu</div>
        <a href="<?= base_url('penyewa') ?>" class="<?= uri_string() === 'penyewa' ? 'active' : '' ?>">
          <span class="icon">🏠</span> Dashboard
        </a>
        <a href="<?= base_url('penyewa/riwayat') ?>" class="<?= strpos(uri_string(),'riwayat') !== false ? 'active' : '' ?>">
          <span class="icon">📜</span> Riwayat Sewa
        </a>
        <a href="<?= base_url('penyewa/profil') ?>" class="<?= strpos(uri_string(),'profil') !== false ? 'active' : '' ?>">
          <span class="icon">👤</span> Profil Saya
        </a>

        <div class="sidebar-section">Cepat</div>
        <a href="<?= base_url('katalog') ?>">
          <span class="icon">🚲</span> Lihat Katalog
        </a>
        <a href="<?= base_url('booking') ?>">
          <span class="icon">📋</span> Pesan Sepeda
        </a>
        <a href="<?= base_url() ?>">
          <span class="icon">🌐</span> Beranda
        </a>
        <a href="<?= base_url('logout') ?>">
          <span class="icon">🚪</span> Logout
        </a>
      </nav>

      <div class="sidebar-user">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:36px;height:36px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;">
            <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
          </div>
          <div>
            <div class="name"><?= $this->session->userdata('nama') ?></div>
            <div class="role">Penyewa</div>
          </div>
        </div>
      </div>
    </div>
  </aside>

  <div class="sidebar-overlay" id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:998;"></div>

  <!-- MAIN -->
  <div class="main-content">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
      <button class="sidebar-toggle" style="background:var(--white);border:1px solid var(--gray-lt);border-radius:8px;padding:8px 12px;cursor:pointer;font-size:1.1rem;display:none;" id="sidebarToggle">☰</button>
      <div style="flex:1;">
        <h2 style="font-size:1.2rem;"><?= isset($title) ? explode(' - ', $title)[0] : 'Dashboard' ?></h2>
      </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">✅ <?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger">⚠️ <?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>