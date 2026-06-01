<section class="section">
    <div class="container">

        <div class="section-header">
            <span class="tag">Pembayaran</span>
            <h2>Selesaikan Pembayaran</h2>
            <p>
                Silakan lakukan pembayaran sesuai total tagihan dan unggah bukti pembayaran.
            </p>
        </div>

        <div class="payment-layout">

            <!-- DETAIL PEMBAYARAN -->
            <div>

                <div class="card mb-3">
                    <div class="card-body">

                        <h3 class="mb-2">Detail Booking</h3>

                        <div class="summary-row">
                            <span>Kode Booking</span>
                            <strong>
                                <?= $booking->kode_booking ?? ('BK-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT)); ?>
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Nama Penyewa</span>
                            <strong><?= htmlspecialchars($booking->nama_penyewa) ?></strong>
                        </div>

                        <div class="summary-row">
                            <span>No WhatsApp</span>
                            <strong><?= htmlspecialchars($booking->no_whatsapp) ?></strong>
                        </div>

                        <div class="summary-row">
                            <span>Tanggal Sewa</span>
                            <strong><?= date('d M Y', strtotime($booking->tanggal_sewa)) ?></strong>
                        </div>

                        <div class="summary-row">
                            <span>Tanggal Kembali</span>
                            <strong><?= date('d M Y', strtotime($booking->tanggal_kembali)) ?></strong>
                        </div>

                        <div class="summary-row">
                            <span>Durasi</span>
                            <strong><?= $booking->durasi_hari ?> Hari</strong>
                        </div>

                    </div>
                </div>

                <div class="card">
                    <div class="card-body">

                        <h3 class="mb-2">Daftar Sepeda</h3>

                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Sepeda</th>
                                        <th>Harga/Hari</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php foreach($items as $item): ?>

                                    <tr>
                                        <td>
                                            <?= $item['nama_sepeda'] ?? ('Sepeda #' . $item['sepeda_id']) ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item['harga'],0,',','.') ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item['subtotal'],0,',','.') ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

            <!-- FORM PEMBAYARAN -->
            <div>

                <div class="summary-box">

                    <h3 class="mb-2">Total Tagihan</h3>

                    <div class="summary-row">
                        <span>Total Pembayaran</span>
                        <strong class="summary-total">
                            Rp <?= number_format($total,0,',','.') ?>
                        </strong>
                    </div>

                    <hr style="margin:20px 0">

                    <h4 class="mb-2">Transfer ke Rekening</h4>

                    <div class="alert alert-info">
                        <div>
                            <strong>BCA</strong><br>
                            1234567890<br>
                            a.n. SepedaKu
                        </div>
                    </div>

                    <form
                        action="<?= base_url('payment/upload/' . $booking->id) ?>"
                        method="post"
                        enctype="multipart/form-data"
                    >

                        <div class="form-group">
                            <label class="form-label">
                                Metode Pembayaran
                            </label>

                            <div class="payment-method selected">
                                <input
                                    type="radio"
                                    name="metode"
                                    value="transfer_bca"
                                    checked
                                >
                                Transfer BCA
                            </div>

                            <div class="payment-method mt-1">
                                <input
                                    type="radio"
                                    name="metode"
                                    value="transfer_bri"
                                >
                                Transfer BRI
                            </div>

                            <div class="payment-method mt-1">
                                <input
                                    type="radio"
                                    name="metode"
                                    value="qris"
                                >
                                QRIS
                            </div>

                            <div class="payment-method mt-1">
                                <input
                                    type="radio"
                                    name="metode"
                                    value="tunai"
                                >
                                Bayar di Tempat
                            </div>
                        </div>

                        <div
                            id="bukti-upload-field"
                            class="form-group"
                        >
                            <label class="form-label">
                                Upload Bukti Pembayaran
                            </label>

                            <input
                                type="file"
                                name="bukti_file"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >

                            <small class="form-text">
                                Format: JPG, PNG, PDF (Maks 2MB)
                            </small>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-block btn-lg"
                        >
                            Kirim Bukti Pembayaran
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>