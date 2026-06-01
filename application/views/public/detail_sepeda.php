<div class="section">
    <div class="container">

        <?php if (!empty($sepeda)) : ?>

            <div class="detail-hero">

                <!-- FOTO -->
                <div class="detail-img">

                    <?php if (!empty($sepeda->foto)) : ?>

                        <img
                            src="<?= base_url('uploads/sepeda/' . $sepeda->foto); ?>"
                            alt="<?= $sepeda->nama; ?>">

                    <?php else : ?>

                        <img
                            src="https://placehold.co/800x500?text=SepedaKu"
                            alt="<?= $sepeda->nama; ?>">

                    <?php endif; ?>

                </div>

                <!-- INFORMASI -->
                <div class="detail-info">

                    <span class="badge badge-success mb-2">
                        Tersedia
                    </span>

                    <h2>
                        <?= $sepeda->nama; ?>
                    </h2>

                    <p class="mt-2">
                        <?= !empty($sepeda->deskripsi)
                            ? $sepeda->deskripsi
                            : 'Sepeda berkualitas yang siap menemani perjalanan Anda.'; ?>
                    </p>

                    <!-- HARGA -->
                    <div class="price-box">

                        <div class="price-row">
                            <span class="label">Harga Sewa</span>

                            <span class="val">
                                Rp <?= number_format($sepeda->harga_hari, 0, ',', '.'); ?>/hari
                            </span>
                        </div>

                        <div class="price-row">
                            <span class="label">Tipe</span>

                            <span class="val">
                                <?= !empty($sepeda->tipe) ? $sepeda->tipe : '-'; ?>
                            </span>
                        </div>

                        <div class="price-row">
                            <span class="label">Status</span>

                            <span class="badge badge-success">
                                Tersedia
                            </span>
                        </div>

                    </div>

                    <!-- SPESIFIKASI -->
                    <h3 class="mt-3">
                        Spesifikasi
                    </h3>

                    <div class="facilities">

                        <?php if (!empty($sepeda->ukuran_frame)) : ?>
                            <span class="facility-tag">
                                Frame <?= $sepeda->ukuran_frame; ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($sepeda->jumlah_gigi)) : ?>
                            <span class="facility-tag">
                                <?= $sepeda->jumlah_gigi; ?> Speed
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($sepeda->berat)) : ?>
                            <span class="facility-tag">
                                <?= $sepeda->berat; ?> Kg
                            </span>
                        <?php endif; ?>

                        <span class="facility-tag">
                            Helm Gratis
                        </span>

                        <span class="facility-tag">
                            Kunci Pengaman
                        </span>

                    </div>

                    <!-- AKSI -->
                    <div class="hero-actions mt-3">

                        <a
                            href="<?= site_url('booking?sepeda_id=' . $sepeda->id); ?>"
                            class="btn btn-primary btn-lg">

                            Booking Sekarang

                        </a>

                        <button
                            class="btn btn-outline btn-lg btn-add-cart"
                            data-id="<?= $sepeda->id; ?>"
                            data-nama="<?= $sepeda->nama; ?>"
                            data-harga="<?= $sepeda->harga_hari; ?>"
                            data-foto="<?= !empty($sepeda->foto)
                                            ? base_url('uploads/sepeda/' . $sepeda->foto)
                                            : ''; ?>">

                            + Tambah Keranjang

                        </button>

                    </div>

                </div>

            </div>

            <!-- INFORMASI TAMBAHAN -->
            <div class="section-sm">

                <div class="grid-3">

                    <div class="card">
                        <div class="card-body text-center">

                            <h3>🚴 Kondisi Prima</h3>

                            <p>
                                Seluruh unit diperiksa dan dirawat secara berkala
                                untuk memastikan kenyamanan berkendara.
                            </p>

                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body text-center">

                            <h3>🛡️ Aman Digunakan</h3>

                            <p>
                                Dilengkapi perlengkapan keselamatan standar
                                untuk perjalanan yang lebih aman.
                            </p>

                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body text-center">

                            <h3>⚡ Siap Pakai</h3>

                            <p>
                                Sepeda siap digunakan kapan saja setelah
                                proses booking dikonfirmasi.
                            </p>

                        </div>
                    </div>

                </div>

            </div>

            <!-- REKOMENDASI -->
            <div class="section-sm">

                <div class="section-header">
                    <span class="tag">Tips</span>
                    <h2>Sebelum Menyewa</h2>
                </div>

                <div class="card">

                    <div class="card-body">

                        <ul style="padding-left:20px; line-height:2;">

                            <li>Pastikan tanggal sewa dan pengembalian sudah sesuai.</li>

                            <li>Gunakan helm selama berkendara.</li>

                            <li>Periksa kondisi sepeda saat serah terima.</li>

                            <li>Simpan bukti pembayaran hingga masa sewa selesai.</li>

                            <li>Kembalikan sepeda tepat waktu untuk menghindari denda.</li>

                        </ul>

                    </div>

                </div>

            </div>

        <?php else : ?>

            <div class="alert alert-danger">
                Data sepeda tidak ditemukan.
            </div>

        <?php endif; ?>

    </div>
</div>