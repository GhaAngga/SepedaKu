```php
<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Riwayat Penyewaan</h2>
        <p>Lihat seluruh aktivitas penyewaan sepeda Anda.</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="val"><?= count($bookings) ?></div>
                <div class="label">Total Booking</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val">
                    <?= count(array_filter($bookings, function($b){ return $b->status == 'dikonfirmasi'; })) ?>
                </div>
                <div class="label">Aktif</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <div class="val">
                    <?= count(array_filter($bookings, function($b){ return $b->status == 'menunggu'; })) ?>
                </div>
                <div class="label">Menunggu</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">🎉</div>
            <div class="stat-info">
                <div class="val">
                    <?= count(array_filter($bookings, function($b){ return $b->status == 'selesai'; })) ?>
                </div>
                <div class="label">Selesai</div>
            </div>
        </div>

    </div>

    <!-- Filter -->
    <div class="card mb-3">

        <div class="card-body">

            <form method="GET"
                  action="<?= current_url() ?>">

                <div class="flex-between flex-wrap gap-2">

                    <div style="max-width:250px;width:100%;">

                        <select name="status"
                                class="form-control">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="menunggu"
                                <?= $status_filter=='menunggu' ? 'selected' : '' ?>>
                                Menunggu
                            </option>

                            <option value="dikonfirmasi"
                                <?= $status_filter=='dikonfirmasi' ? 'selected' : '' ?>>
                                Dikonfirmasi
                            </option>

                            <option value="selesai"
                                <?= $status_filter=='selesai' ? 'selected' : '' ?>>
                                Selesai
                            </option>

                            <option value="dibatalkan"
                                <?= $status_filter=='dibatalkan' ? 'selected' : '' ?>>
                                Dibatalkan
                            </option>

                        </select>

                    </div>

                    <div class="flex gap-2">

                        <button type="submit"
                                class="btn btn-primary">
                            🔍 Filter
                        </button>

                        <a href="<?= base_url('penyewa/riwayat') ?>"
                           class="btn btn-outline">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Tabel Riwayat -->
    <div class="card">

        <div class="card-body">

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
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach($bookings as $booking): ?>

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

                                    switch($booking->status){

                                        case 'dikonfirmasi':
                                            $badge = 'badge-success';
                                            break;

                                        case 'menunggu':
                                            $badge = 'badge-warning';
                                            break;

                                        case 'selesai':
                                            $badge = 'badge-info';
                                            break;

                                        case 'dibatalkan':
                                            $badge = 'badge-danger';
                                            break;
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

                <div class="text-center"
                     style="padding:60px 20px;">

                    <div style="font-size:60px;">
                        🚲
                    </div>

                    <h3>
                        Belum Ada Riwayat Penyewaan
                    </h3>

                    <p style="margin:15px 0;color:#666;">
                        Anda belum memiliki data penyewaan sepeda.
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
