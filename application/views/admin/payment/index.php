<div class="main-content">

    <div class="page-header">
        <h2>Verifikasi Pembayaran</h2>
        <p>Kelola dan verifikasi pembayaran penyewaan sepeda.</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($menunggu) ? $menunggu : 0 ?>
                </div>
                <div class="label">Menunggu Verifikasi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($terverifikasi) ? $terverifikasi : 0 ?>
                </div>
                <div class="label">Terverifikasi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">❌</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($ditolak) ? $ditolak : 0 ?>
                </div>
                <div class="label">Ditolak</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">💰</div>
            <div class="stat-info">
                <div class="val">
                    Rp <?= number_format(isset($total_pembayaran) ? $total_pembayaran : 0,0,',','.') ?>
                </div>
                <div class="label">Total Pembayaran</div>
            </div>
        </div>

    </div>

    <!-- Tabel Pembayaran -->
    <div class="card">

        <div class="card-body">

            <div class="flex-between mb-2">
                <h3>Daftar Pembayaran</h3>
            </div>

            <div class="table-wrap">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penyewa</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($payments)): ?>

                        <?php foreach($payments as $payment): ?>

                        <tr>

                            <td>
                                <?= $payment->kode_booking ?>
                            </td>

                            <td>
                                <?= $payment->nama_penyewa ?>
                            </td>

                            <td>
                                <?= strtoupper($payment->metode) ?>
                            </td>

                            <td>
                                Rp <?= number_format($payment->jumlah,0,',','.') ?>
                            </td>

                            <td>

                                <?php if(!empty($payment->bukti_file)): ?>

                                    <a href="<?= base_url('uploads/payments/'.$payment->bukti_file) ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-outline">
                                        👁 Lihat Bukti
                                    </a>

                                <?php else: ?>

                                    <span class="badge badge-secondary">
                                        Tidak Ada
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?php
                                $badge = 'badge-secondary';

                                if($payment->status == 'menunggu'){
                                    $badge = 'badge-warning';
                                }elseif($payment->status == 'terverifikasi'){
                                    $badge = 'badge-success';
                                }elseif($payment->status == 'ditolak'){
                                    $badge = 'badge-danger';
                                }
                                ?>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($payment->status) ?>
                                </span>

                            </td>

                            <td>

                                <?php if($payment->status == 'menunggu'): ?>

                                    <div class="table-actions">

                                        <a href="<?= base_url('admin/payment/verifikasi/'.$payment->id.'/terverifikasi') ?>"
                                           class="btn btn-sm btn-primary"
                                           onclick="return confirm('Verifikasi pembayaran ini?')">
                                            ✅ Verifikasi
                                        </a>

                                        <a href="<?= base_url('admin/payment/verifikasi/'.$payment->id.'/ditolak') ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Tolak pembayaran ini?')">
                                            ❌ Tolak
                                        </a>

                                    </div>

                                <?php else: ?>

                                    <span class="badge badge-info">
                                        Sudah Diproses
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data pembayaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>