<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Dashboard Penyewa</h2>
        <p>Selamat datang kembali, <?= $this->session->userdata('nama'); ?> 👋</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="val"><?= $total ?></div>
                <div class="label">Total Booking</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val"><?= $aktif ?></div>
                <div class="label">Booking Aktif</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <div class="val"><?= $menunggu ?></div>
                <div class="label">Menunggu Konfirmasi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">🎉</div>
            <div class="stat-info">
                <div class="val"><?= $selesai ?></div>
                <div class="label">Selesai</div>
            </div>
        </div>

    </div>

    <!-- Booking Terbaru -->
    <div class="card">

        <div class="card-body">

            <div class="flex-between mb-2">
                <h3>Riwayat Booking Terbaru</h3>

                <a href="<?= base_url('penyewa/riwayat') ?>"
                   class="btn btn-primary btn-sm">
                    Lihat Semua
                </a>
            </div>

            <?php if(!empty($bookings)): ?>

                <div class="table-wrap">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Tanggal Sewa</th>
                                <th>Tanggal Kembali</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach(array_slice($bookings,0,5) as $booking): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= $booking->kode_booking ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= date('d M Y', strtotime($booking->tanggal_sewa)) ?>
                                </td>

                                <td>
                                    <?= date('d M Y', strtotime($booking->tanggal_kembali)) ?>
                                </td>

                                <td>
                                    <?= $booking->durasi_hari ?> Hari
                                </td>

                                <td>

                                    <?php
                                    $badge = 'badge-secondary';

                                    if($booking->status == 'dikonfirmasi'){
                                        $badge = 'badge-success';
                                    }
                                    elseif($booking->status == 'menunggu'){
                                        $badge = 'badge-warning';
                                    }
                                    elseif($booking->status == 'dibatalkan'){
                                        $badge = 'badge-danger';
                                    }
                                    elseif($booking->status == 'selesai'){
                                        $badge = 'badge-info';
                                    }
                                    ?>

                                    <span class="badge <?= $badge ?>">
                                        <?= ucfirst($booking->status) ?>
                                    </span>

                                </td>

                                <td>

                                    <a href="<?= base_url('penyewa/invoice/'.$booking->id) ?>"
                                       class="btn btn-primary btn-sm">
                                        📄 Invoice
                                    </a>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center" style="padding:50px 0;">

                    <h1>🚲</h1>

                    <h3>Belum Ada Booking</h3>

                    <p style="margin:15px 0;">
                        Anda belum melakukan pemesanan sepeda.
                    </p>

                    <a href="<?= base_url('katalog') ?>"
                       class="btn btn-primary">
                        Mulai Sewa Sekarang
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>
```
