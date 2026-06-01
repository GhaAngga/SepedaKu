<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
  <style>
    body { background: linear-gradient(135deg, #0f4c2a 0%, #27ae60 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
    .auth-card { background:#fff; border-radius:20px; padding:40px; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,.2); }
    .auth-logo  { text-align:center; margin-bottom:28px; }
    .auth-logo .logo { font-size:2rem; font-weight:800; color:var(--primary); }
    .auth-logo p { color:var(--gray); font-size:.88rem; margin-top:4px; }
    .auth-footer { text-align:center; margin-top:20px; font-size:.87rem; color:var(--gray); }
    .auth-footer a { color:var(--primary); font-weight:600; }
    .divider { text-align:center; margin:16px 0; color:var(--gray); font-size:.85rem; position:relative; }
    .divider::before, .divider::after { content:''; position:absolute; top:50%; width:40%; height:1px; background:var(--gray-lt); }
    .divider::before { left:0; } .divider::after { right:0; }
  </style>
</head>
<body>

<div class="auth-card">
  <div class="auth-logo">
    <div class="logo">🚲 SepedaKu</div>
    <p>Masuk ke akun Anda</p>
  </div>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <form method="POST" action="<?= base_url('login/proses') ?>">
    <?= form_open('') /* CSRF token */ ?>
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-group">
      <label class="form-label">📧 Email</label>
      <input type="email" name="email" class="form-control" placeholder="email@example.com" required autofocus>
    </div>
    <div class="form-group">
      <label class="form-label">🔒 Password</label>
      <input type="password" name="password" class="form-control" placeholder="Password Anda" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
      Masuk Sekarang →
    </button>
  </form>

  <!-- Demo Akun -->
  <div class="divider">Demo Akun</div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
    <div style="background:#f8fffe;border:1px solid #d5f5e3;border-radius:8px;padding:12px;font-size:.8rem;">
      <strong>👑 Admin</strong><br>
      admin@sepedaku.com<br>
      <span style="color:var(--gray);">password: password</span>
    </div>
    <div style="background:#f8fffe;border:1px solid #d5f5e3;border-radius:8px;padding:12px;font-size:.8rem;">
      <strong>👤 Penyewa</strong><br>
      penyewa@demo.com<br>
      <span style="color:var(--gray);">password: password</span>
    </div>
  </div>

  <div class="auth-footer">
    Belum punya akun? <a href="<?= base_url('register') ?>">Daftar Gratis</a>
  </div>
  <div class="auth-footer" style="margin-top:8px;">
    <a href="<?= base_url() ?>">← Kembali ke Beranda</a>
  </div>
</div>

<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>