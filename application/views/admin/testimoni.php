<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Kelola Testimoni</h2>
        <p>Kelola ulasan dan testimoni dari pelanggan SepedaKu.</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon blue">💬</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($total_testimoni) ? $total_testimoni : 0 ?>
                </div>
                <div class="label">Total Testimoni</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($ditampilkan) ? $ditampilkan : 0 ?>
                </div>
                <div class="label">Ditampilkan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($pending) ? $pending : 0 ?>
                </div>
                <div class="label">Pending</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">⭐</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($rata_rating) ? number_format($rata_rating,1) : '0.0' ?>
                </div>
                <div class="label">Rata-rata Rating</div>
            </div>
        </div>

    </div>

    <!-- Filter -->
    <div class="card mb-3">

        <div class="card-body">

            <form method="GET">

                <div class="flex gap-2 flex-wrap">

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama pelanggan..."
                        style="max-width:300px"
                        value="<?= $this->input->get('keyword') ?>">

                    <select
                        name="status"
                        class="form-control"
                        style="max-width:200px">

                        <option value="">Semua Status</option>
                        <option value="1">Ditampilkan</option>
                        <option value="0">Disembunyikan</option>

                    </select>

                    <button class="btn btn-primary">
                        🔍 Filter
                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Data Testimoni -->
    <div class="card">

        <div class="card-body">

            <div class="flex-between mb-2">
                <h3>Daftar Testimoni</h3>
            </div>

            <div class="table-wrap">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Rating</th>
                            <th>Testimoni</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($testimoni)): ?>

                        <?php foreach($testimoni as $item): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= $item->nama ?>
                                </strong>
                            </td>

                            <td>

                                <?php
                                $rating = (int)$item->rating;

                                for($i=1; $i<=5; $i++):
                                    echo ($i <= $rating)
                                        ? '⭐'
                                        : '☆';
                                endfor;
                                ?>

                                <br>

                                <small>
                                    <?= $rating ?>/5
                                </small>

                            </td>

                            <td>

                                <div style="
                                    max-width:400px;
                                    white-space:normal;
                                    line-height:1.5;
                                ">
                                    <?= $item->komentar ?>
                                </div>

                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($item->created_at)) ?>
                            </td>

                            <td>

                                <?php if($item->is_show == 1): ?>

                                    <span class="badge badge-success">
                                        Ditampilkan
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-warning">
                                        Disembunyikan
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="table-actions">

                                    <?php if($item->is_show == 1): ?>

                                        <a href="<?= base_url('admin/testimoni/status/'.$item->id.'/0') ?>"
                                           class="btn btn-sm btn-warning"
                                           onclick="return confirm('Sembunyikan testimoni ini?')">
                                            🙈 Sembunyikan
                                        </a>

                                    <?php else: ?>

                                        <a href="<?= base_url('admin/testimoni/status/'.$item->id.'/1') ?>"
                                           class="btn btn-sm btn-primary"
                                           onclick="return confirm('Tampilkan testimoni ini?')">
                                            👁 Tampilkan
                                        </a>

                                    <?php endif; ?>

                                    <button
                                        class="btn btn-sm btn-danger"
                                        onclick="konfirmasiHapus(
                                            '<?= base_url('admin/testimoni/hapus/'.$item->id) ?>',
                                            'Testimoni <?= addslashes($item->nama) ?>'
                                        )">
                                        🗑 Hapus
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center">

                                <div style="padding:40px 0">

                                    <h3>💬</h3>

                                    <p>
                                        Belum ada testimoni pelanggan.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>