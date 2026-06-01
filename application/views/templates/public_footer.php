<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <!-- Brand -->
      <div class="footer-brand">
        <div class="logo">🚲 Sepeda<span>Ku</span></div>
        <p style="font-size:.88rem;line-height:1.7;max-width:280px;">
          Platform penyewaan sepeda terpercaya. Nikmati perjalanan seru dengan sepeda berkualitas dan harga terjangkau.
        </p>
        <div style="display:flex;gap:12px;margin-top:16px;">
          <a href="https://wa.me/628123456789" style="color:var(--accent);font-size:1.4rem;" title="WhatsApp">📱</a>
          <a href="#" style="color:var(--accent);font-size:1.4rem;" title="Instagram">📸</a>
          <a href="#" style="color:var(--accent);font-size:1.4rem;" title="Facebook">💬</a>
        </div>
      </div>

      <!-- Navigasi -->
      <div>
        <h4>Menu</h4>
        <ul class="footer-links">
          <li><a href="<?= base_url() ?>">🏠 Beranda</a></li>
          <li><a href="<?= base_url('katalog') ?>">🚲 Katalog Sepeda</a></li>
          <li><a href="<?= base_url('booking') ?>">📋 Pesan Sekarang</a></li>
          <li><a href="<?= base_url('keranjang') ?>">🛒 Keranjang</a></li>
        </ul>
      </div>

      <!-- Akun -->
      <div>
        <h4>Akun</h4>
        <ul class="footer-links">
          <li><a href="<?= base_url('login') ?>">🔑 Login</a></li>
          <li><a href="<?= base_url('register') ?>">📝 Daftar</a></li>
          <li><a href="<?= base_url('penyewa') ?>">👤 Dashboard</a></li>
          <li><a href="<?= base_url('penyewa/riwayat') ?>">📜 Riwayat Sewa</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div>
        <h4>Hubungi Kami</h4>
        <ul class="footer-links">
          <li>📍 Jl. Contoh No. 123<br>Kota Anda, Indonesia</li>
          <li style="margin-top:8px;">📞 0812-3456-7890</li>
          <li>✉️ info@sepedaku.com</li>
          <li style="margin-top:8px;">⏰ Buka: 07.00 – 21.00</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© <?= date('Y') ?> SepedaKu. Dibuat dengan ❤️ untuk pembelajaran CodeIgniter 3.</p>
    </div>
  </div>
</footer>

<!-- JavaScript -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>