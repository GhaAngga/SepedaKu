<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
  <style>
    body { background: linear-gradient(135deg, #0f4c2a 0%, #27ae60 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
    .auth-card { background:#fff; border-radius:20px; padding:40px; width:100%; max-width:460px; box-shadow:0 20px 60px rgba(0,0,0,.2); }
    .auth-logo  { text-align:center; margin-bottom:24px; }
    .auth-logo .logo { font-size:1.8rem; font-weight:800; color:var(--primary); }
    .auth-footer { text-align:center; margin-top:16px; font-size:.87rem; color:var(--gray); }
    .auth-footer a { color:var(--primary); font-weight:600; }
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    @media(max-width:480px) { .grid-2 { grid-template-columns:1fr; } }
  </style>
</head>
<body>

<div class="auth-card">
  <div class="auth-logo">
    <div class="logo">🚲 SepedaKu</div>
    <p style="color:var(--gray);font-size:.88rem;">Buat akun gratis Anda</p>
  </div>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <form method="POST" action="<?= base_url('register/proses') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">👤 Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
      </div>
      <div class="form-group">
        <label class="form-label">📞 No. HP / WA</label>
        <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">📧 Email</label>
      <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
    </div>

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">🔒 Password</label>
        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">
      </div>
      <div class="form-group">
        <label class="form-label">🔒 Konfirmasi</label>
        <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
      </div>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg">
      Daftar Sekarang →
    </button>
  </form>

  <div class="auth-footer">
    Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk di sini</a>
  </div>
  <div class="auth-footer" style="margin-top:8px;">
    <a href="<?= base_url() ?>">← Kembali ke Beranda</a>
  </div>
</div>

<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>