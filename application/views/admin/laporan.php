<div class="main-content">

    <div class="page-header">
        <h2>Laporan Penyewaan</h2>
        <p>Monitoring transaksi, pendapatan, dan aktivitas penyewaan sepeda.</p>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">

            <form method="GET" action="<?= current_url() ?>">

                <div class="grid-4">

                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            class="form-control"
                            value="<?= $this->input->get('tanggal_awal') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="<?= $this->input->get('tanggal_akhir') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="dikonfirmasi">Dikonfirmasi</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary btn-block">
                            🔍 Filter
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($total_booking) ? $total_booking : 0 ?>
                </div>
                <div class="label">Total Booking</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($booking_selesai) ? $booking_selesai : 0 ?>
                </div>
                <div class="label">Booking Selesai</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">🚲</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($sepeda_disewa) ? $sepeda_disewa : 0 ?>
                </div>
                <div class="label">Sepeda Disewa</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">💰</div>
            <div class="stat-info">
                <div class="val">
                    Rp <?= number_format(isset($pendapatan) ? $pendapatan : 0,0,',','.') ?>
                </div>
                <div class="label">Total Pendapatan</div>
            </div>
        </div>

    </div>

    <!-- Grafik -->
    <div class="card mb-3">
        <div class="card-body">

            <div class="flex-between mb-2">
                <h3>Grafik Pendapatan Bulanan</h3>
            </div>

            <canvas id="chartPendapatan" height="90"></canvas>

        </div>
    </div>

    <!-- Data Laporan -->
    <div class="card">

        <div class="card-body">

            <div class="flex-between mb-2">

                <h3>Data Transaksi</h3>

                <div class="flex gap-2">

                    <a href="<?= base_url('admin/laporan/export_excel') ?>"
                       class="btn btn-success">
                        📊 Export Excel
                    </a>

                    <a href="<?= base_url('admin/laporan/export_pdf') ?>"
                       class="btn btn-danger">
                        📄 Export PDF
                    </a>

                    <button onclick="window.print()"
                            class="btn btn-outline">
                        🖨 Cetak
                    </button>

                </div>

            </div>

            <div class="table-wrap">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penyewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Tanggal Kembali</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($laporan)): ?>

                        <?php foreach($laporan as $row): ?>

                        <tr>

                            <td>
                                <?= $row->kode_booking ?>
                            </td>

                            <td>
                                <?= $row->nama_penyewa ?>
                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($row->tanggal_sewa)) ?>
                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($row->tanggal_kembali)) ?>
                            </td>

                            <td>
                                <?= $row->durasi_hari ?> Hari
                            </td>

                            <td>

                                <?php
                                $badge = 'badge-secondary';

                                if($row->status=='menunggu'){
                                    $badge='badge-warning';
                                }elseif($row->status=='dikonfirmasi'){
                                    $badge='badge-info';
                                }elseif($row->status=='selesai'){
                                    $badge='badge-success';
                                }elseif($row->status=='dibatalkan'){
                                    $badge='badge-danger';
                                }
                                ?>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($row->status) ?>
                                </span>

                            </td>

                            <td>
                                Rp <?= number_format($row->total_harga,0,',','.') ?>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data laporan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('chartPendapatan');

if(ctx){

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(isset($chart_labels) ? $chart_labels : ['Jan','Feb','Mar','Apr','Mei','Jun']) ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?= json_encode(isset($chart_data) ? $chart_data : [1000000,1500000,2000000,1800000,2400000,3000000]) ?>,
                tension: 0.4
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:true
        }
    });

}

</script>