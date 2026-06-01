<!-- HERO SECTION -->
<section class="hero">
    <div class="container grid-2">
        <div class="hero-content">
            <div class="hero-badge">
                🚴 Sewa Sepeda Praktis & Terjangkau
            </div>

            <h1>Jelajahi Kota dengan Sepeda Favoritmu</h1>

            <p>
                Nikmati pengalaman bersepeda yang nyaman dengan berbagai pilihan
                sepeda gunung, lipat, city bike, hingga sepeda listrik.
                Booking online mudah, cepat, dan aman.
            </p>

            <div class="hero-actions">
                <a href="<?= site_url('katalog'); ?>" class="btn btn-primary btn-lg">
                    Lihat Katalog
                </a>

                <a href="<?= site_url('booking'); ?>" class="btn btn-white btn-lg">
                    Booking Sekarang
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="<?= base_url('assets/images/hero-bike.png'); ?>" alt="SepedaKu">
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="section">
    <div class="container">

        <div class="section-header">
            <span class="tag">Kenapa Memilih Kami</span>
            <h2>Keunggulan SepedaKu</h2>
            <p>
                Memberikan layanan penyewaan sepeda yang mudah, aman dan terpercaya.
            </p>
        </div>

        <div class="grid-3">

            <div class="card feature-card">
                <div class="icon-wrap">🚴</div>
                <h3>Sepeda Berkualitas</h3>
                <p>Unit selalu dirawat dan siap digunakan kapan saja.</p>
            </div>

            <div class="card feature-card">
                <div class="icon-wrap">⚡</div>
                <h3>Booking Cepat</h3>
                <p>Pesan sepeda hanya dalam beberapa menit secara online.</p>
            </div>

            <div class="card feature-card">
                <div class="icon-wrap">🛡️</div>
                <h3>Aman & Terpercaya</h3>
                <p>Data pelanggan dan transaksi dijamin aman.</p>
            </div>

        </div>

    </div>
</section>

<!-- DAFTAR SEPEDA -->
<section class="section" style="background:#f8f9fa;">
    <div class="container">

        <div class="section-header">
            <span class="tag">Katalog</span>
            <h2>Sepeda Tersedia</h2>
            <p>
                Pilih sepeda sesuai kebutuhan perjalanan dan aktivitas Anda.
            </p>
        </div>

        <div class="grid-4">

            <?php if(!empty($sepeda)): ?>

                <?php foreach($sepeda as $s): ?>

                    <div class="card bike-card">

                        <div class="bike-img">

                            <?php if(!empty($s->foto)): ?>
                                <img src="<?= base_url('uploads/sepeda/'.$s->foto); ?>" alt="<?= $s->nama; ?>">
                            <?php else: ?>
                                <img src="https://placehold.co/400x250?text=Sepeda" alt="<?= $s->nama; ?>">
                            <?php endif; ?>

                            <span class="badge-status status-tersedia">
                                Tersedia
                            </span>

                        </div>

                        <div class="card-body">

                            <div class="bike-name">
                                <?= $s->nama; ?>
                            </div>

                            <div class="bike-type">
                                <?= $s->tipe ?? 'Sepeda'; ?>
                            </div>

                            <div class="bike-price">
                                Rp <?= number_format($s->harga_hari,0,',','.'); ?>
                                <span>/ hari</span>
                            </div>

                        </div>

                        <div class="card-footer">

                            <div class="flex gap-1">

                                <a href="<?= site_url('sepeda/'.$s->id); ?>"
                                   class="btn btn-outline btn-sm">
                                    Detail
                                </a>

                                <button
                                    class="btn btn-primary btn-sm btn-add-cart"
                                    data-id="<?= $s->id; ?>"
                                    data-nama="<?= $s->nama; ?>"
                                    data-harga="<?= $s->harga_hari; ?>"
                                    data-foto="<?= !empty($s->foto) ? base_url('uploads/sepeda/'.$s->foto) : ''; ?>">
                                    + Keranjang
                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="alert alert-info">
                    Belum ada sepeda yang tersedia.
                </div>

            <?php endif; ?>

        </div>

        <div class="text-center mt-3">
            <a href="<?= site_url('katalog'); ?>" class="btn btn-primary">
                Lihat Semua Sepeda
            </a>
        </div>

    </div>
</section>

<!-- STATISTIK -->
<section class="section">
    <div class="container">

        <div class="grid-4">

            <div class="stat-card">
                <div class="stat-icon green">🚴</div>
                <div class="stat-info">
                    <div class="val"><?= !empty($sepeda) ? count($sepeda) : 0; ?>+</div>
                    <div class="label">Unit Sepeda</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">😊</div>
                <div class="stat-info">
                    <div class="val">500+</div>
                    <div class="label">Pelanggan</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">⭐</div>
                <div class="stat-info">
                    <div class="val">4.9</div>
                    <div class="label">Rating</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">🏆</div>
                <div class="stat-info">
                    <div class="val">5+</div>
                    <div class="label">Tahun Pengalaman</div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- TESTIMONI -->
<section class="section" style="background:#f8f9fa;">
    <div class="container">

        <div class="section-header">
            <span class="tag">Testimoni</span>
            <h2>Apa Kata Pelanggan?</h2>
            <p>
                Pengalaman pelanggan yang telah menggunakan layanan SepedaKu.
            </p>
        </div>

        <div class="grid-3">

            <?php if(!empty($testimoni)): ?>

                <?php foreach($testimoni as $t): ?>

                    <div class="testi-card">

                        <div class="testi-stars">
                            ⭐⭐⭐⭐⭐
                        </div>

                        <div class="testi-text">
                            "<?= $t->komentar; ?>"
                        </div>

                        <div class="testi-author">
                            <div class="avatar">
                                <?= strtoupper(substr($t->nama,0,1)); ?>
                            </div>

                            <div class="info">
                                <div class="name">
                                    <?= $t->nama; ?>
                                </div>

                                <div class="date">
                                    Pelanggan SepedaKu
                                </div>
                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="alert alert-info">
                    Belum ada testimoni.
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">

        <div class="card" style="background:linear-gradient(135deg,#27ae60,#2ecc71);color:white;padding:50px;text-align:center;">

            <h2 style="color:white;">
                Siap Bersepeda Hari Ini?
            </h2>

            <p style="color:white;max-width:600px;margin:15px auto;">
                Pesan sepeda favorit Anda sekarang dan nikmati pengalaman
                bersepeda yang menyenangkan bersama SepedaKu.
            </p>

            <a href="<?= site_url('booking'); ?>" class="btn btn-white btn-lg">
                Booking Sekarang
            </a>

        </div>

    </div>
</section>