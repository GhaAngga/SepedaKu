<!-- Page Header -->
<div class="page-header">
    <h2>Manajemen Booking</h2>
    <p>Kelola seluruh data pemesanan sepeda dari pelanggan.</p>
</div>

<!-- Flash Message -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success">
    <?= $this->session->flashdata('success'); ?>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
    <?= $this->session->flashdata('error'); ?>
</div>
<?php endif; ?>

<!-- Statistik -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div class="stat-info">
            <div class="val"><?= count($bookings ?? []) ?></div>
            <div class="label">Total Booking</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">⏳</div>
        <div class="stat-info">
            <div class="val">
                <?= count(array_filter($bookings ?? [], function($b){ return $b->status == 'menunggu'; })) ?>
            </div>
            <div class="label">Menunggu</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
            <div class="val">
                <?= count(array_filter($bookings ?? [], function($b){ return $b->status == 'dikonfirmasi'; })) ?>
            </div>
            <div class="label">Dikonfirmasi</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">❌</div>
        <div class="stat-info">
            <div class="val">
                <?= count(array_filter($bookings ?? [], function($b){ return $b->status == 'dibatalkan'; })) ?>
            </div>
            <div class="label">Dibatalkan</div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="filter-bar">
    <form method="get" id="filter-form">
        <div class="filter-row">

            <div class="filter-group">
                <label>Status Booking</label>
                <select name="status" class="form-control filter-auto-submit">
                    <option value="">Semua Status</option>
                    <option value="menunggu" <?= ($this->input->get('status')=='menunggu')?'selected':'' ?>>
                        Menunggu
                    </option>
                    <option value="dikonfirmasi" <?= ($this->input->get('status')=='dikonfirmasi')?'selected':'' ?>>
                        Dikonfirmasi
                    </option>
                    <option value="selesai" <?= ($this->input->get('status')=='selesai')?'selected':'' ?>>
                        Selesai
                    </option>
                    <option value="dibatalkan" <?= ($this->input->get('status')=='dibatalkan')?'selected':'' ?>>
                        Dibatalkan
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label>Cari Booking</label>
                <input type="text"
                       name="keyword"
                       value="<?= $this->input->get('keyword') ?>"
                       class="form-control"
                       placeholder="Kode booking / nama penyewa">
            </div>

            <div>
                <button type="submit" class="btn btn-primary">
                    🔍 Cari
                </button>
            </div>

        </div>
    </form>
</div>

<!-- Tabel Booking -->
<div class="card">
    <div class="card-body">

        <div class="table-wrap">
            <table class="table">

                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Penyewa</th>
                        <th>Tanggal Sewa</th>
                        <th>Tanggal Kembali</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="250">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($bookings)): ?>
                    <?php foreach($bookings as $booking): ?>

                    <tr>
                        <td>
                            <strong>
                                <?= $booking->kode_booking ?>
                            </strong>
                        </td>

                        <td>
                            <?= $booking->nama_user ?? '-' ?>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($booking->tanggal_sewa)) ?>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($booking->tanggal_kembali)) ?>
                        </td>

                        <td>
                            Rp <?= number_format($booking->total_bayar,0,',','.') ?>
                        </td>

                        <td>

                            <?php if($booking->status == 'menunggu'): ?>
                                <span class="badge badge-warning">
                                    Menunggu
                                </span>

                            <?php elseif($booking->status == 'dikonfirmasi'): ?>
                                <span class="badge badge-success">
                                    Dikonfirmasi
                                </span>

                            <?php elseif($booking->status == 'selesai'): ?>
                                <span class="badge badge-info">
                                    Selesai
                                </span>

                            <?php else: ?>
                                <span class="badge badge-danger">
                                    Dibatalkan
                                </span>
                            <?php endif; ?>

                        </td>

                        <td>
                            <div class="table-actions">

                                <?php if($booking->status == 'menunggu'): ?>

                                <a href="<?= base_url('admin/booking/status/'.$booking->id.'/dikonfirmasi') ?>"
                                   class="btn btn-sm btn-primary">
                                    ✅ Konfirmasi
                                </a>

                                <a href="<?= base_url('admin/booking/status/'.$booking->id.'/dibatalkan') ?>"
                                   class="btn btn-sm btn-danger">
                                    ❌ Tolak
                                </a>

                                <?php endif; ?>

                                <?php if($booking->status == 'dikonfirmasi'): ?>

                                <a href="<?= base_url('admin/booking/status/'.$booking->id.'/selesai') ?>"
                                   class="btn btn-sm btn-secondary">
                                    ✔ Selesai
                                </a>

                                <?php endif; ?>

                                <a href="<?= base_url('admin/invoice/'.$booking->id) ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-outline">
                                    🧾 Detail
                                </a>

                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data booking.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>