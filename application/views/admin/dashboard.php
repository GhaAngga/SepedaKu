<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di panel administrasi SepedaKu.</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon green">
                🚲
            </div>
            <div class="stat-info">
                <div class="val"><?= isset($total_sepeda) ? $total_sepeda : 0 ?></div>
                <div class="label">Total Sepeda</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                📋
            </div>
            <div class="stat-info">
                <div class="val"><?= isset($total_booking) ? $total_booking : 0 ?></div>
                <div class="label">Total Booking</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                ⏳
            </div>
            <div class="stat-info">
                <div class="val"><?= isset($booking_menunggu) ? $booking_menunggu : 0 ?></div>
                <div class="label">Menunggu Konfirmasi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                💰
            </div>
            <div class="stat-info">
                <div class="val">
                    Rp <?= number_format(isset($pendapatan) ? $pendapatan : 0, 0, ',', '.') ?>
                </div>
                <div class="label">Pendapatan</div>
            </div>
        </div>

    </div>

    <!-- Menu Cepat -->
    <div class="card mb-3">
        <div class="card-body">
            <h3 class="mb-2">Menu Cepat</h3>

            <div class="flex flex-wrap gap-2">

                <a href="<?= base_url('admin/sepeda') ?>" class="btn btn-primary">
                    🚲 Kelola Sepeda
                </a>

                <a href="<?= base_url('admin/booking') ?>" class="btn btn-secondary">
                    📋 Kelola Booking
                </a>

                <a href="<?= base_url('admin/payment') ?>" class="btn btn-outline">
                    💳 Verifikasi Pembayaran
                </a>

                <a href="<?= base_url('admin/laporan') ?>" class="btn btn-outline">
                    📊 Laporan
                </a>

            </div>
        </div>
    </div>

    <!-- Booking Terbaru -->
    <div class="card mb-3">
        <div class="card-body">

            <div class="flex-between mb-2">
                <h3>Booking Terbaru</h3>

                <a href="<?= base_url('admin/booking') ?>" class="btn btn-sm btn-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Nama Penyewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if (!empty($bookings)): ?>
                        <?php foreach ($bookings as $booking): ?>

                        <tr>
                            <td>
                                <?= $booking->kode_booking ?>
                            </td>

                            <td>
                                <?= $booking->nama_penyewa ?>
                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($booking->tanggal_sewa)) ?>
                            </td>

                            <td>
                                <?php
                                $badge = 'badge-secondary';

                                if ($booking->status == 'menunggu') {
                                    $badge = 'badge-warning';
                                } elseif ($booking->status == 'dikonfirmasi') {
                                    $badge = 'badge-info';
                                } elseif ($booking->status == 'selesai') {
                                    $badge = 'badge-success';
                                } elseif ($booking->status == 'dibatalkan') {
                                    $badge = 'badge-danger';
                                }
                                ?>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($booking->status) ?>
                                </span>
                            </td>

                            <td>
                                Rp <?= number_format($booking->total_harga ?? 0, 0, ',', '.') ?>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data booking.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Grafik Booking -->
    <div class="card">
        <div class="card-body">
            <h3 class="mb-2">Statistik Booking Bulanan</h3>

            <canvas id="bookingChart" height="100"></canvas>
        </div>
    </div>

</div>

<script>
const ctx = document.getElementById('bookingChart');

if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(isset($chart_labels) ? $chart_labels : ['Jan','Feb','Mar','Apr','Mei','Jun']) ?>,
            datasets: [{
                label: 'Jumlah Booking',
                data: <?= json_encode(isset($chart_data) ? $chart_data : [12,18,10,22,15,25]) ?>
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
}
</script>