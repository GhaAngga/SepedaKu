<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <h2>Kelola Sepeda</h2>
        <p>Manajemen data sepeda yang tersedia untuk disewakan.</p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon blue">🚲</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($total_sepeda) ? $total_sepeda : count($sepeda ?? []) ?>
                </div>
                <div class="label">Total Sepeda</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($tersedia) ? $tersedia : 0 ?>
                </div>
                <div class="label">Tersedia</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">🔄</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($disewa) ? $disewa : 0 ?>
                </div>
                <div class="label">Sedang Disewa</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">🛠️</div>
            <div class="stat-info">
                <div class="val">
                    <?= isset($maintenance) ? $maintenance : 0 ?>
                </div>
                <div class="label">Maintenance</div>
            </div>
        </div>

    </div>

    <!-- Filter dan Tombol -->
    <div class="card mb-3">

        <div class="card-body">

            <div class="flex-between flex-wrap gap-2">

                <form method="GET" action="<?= current_url() ?>" style="flex:1;max-width:400px;">

                    <div class="flex gap-2">

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari nama sepeda..."
                            value="<?= $this->input->get('keyword') ?>">

                        <button class="btn btn-primary">
                            🔍
                        </button>

                    </div>

                </form>

                <a href="<?= base_url('admin/sepeda/tambah') ?>"
                   class="btn btn-primary">
                    ➕ Tambah Sepeda
                </a>

            </div>

        </div>

    </div>

    <!-- Tabel Data -->
    <div class="card">

        <div class="card-body">

            <div class="table-wrap">

                <table class="table">

                    <thead>
                        <tr>
                            <th width="80">Foto</th>
                            <th>Nama Sepeda</th>
                            <th>Tipe</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($sepeda)): ?>

                        <?php foreach($sepeda as $item): ?>

                        <tr>

                            <td>

                                <?php if(!empty($item->foto)): ?>

                                    <img
                                        src="<?= base_url('uploads/sepeda/'.$item->foto) ?>"
                                        alt="<?= $item->nama ?>"
                                        style="
                                            width:60px;
                                            height:60px;
                                            object-fit:cover;
                                            border-radius:8px;
                                        ">

                                <?php else: ?>

                                    <img
                                        src="https://placehold.co/60x60?text=🚲"
                                        alt="Sepeda"
                                        style="border-radius:8px;">

                                <?php endif; ?>

                            </td>

                            <td>
                                <strong><?= $item->nama ?></strong>

                                <?php if(!empty($item->deskripsi)): ?>
                                    <br>
                                    <small style="color:#666;">
                                        <?= character_limiter(strip_tags($item->deskripsi),60) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= $item->tipe ?>
                            </td>

                            <td>
                                Rp <?= number_format($item->harga_hari,0,',','.') ?>
                            </td>

                            <td>

                                <?php
                                $badge = 'badge-secondary';

                                if($item->status == 'tersedia'){
                                    $badge = 'badge-success';
                                }
                                elseif($item->status == 'disewa'){
                                    $badge = 'badge-warning';
                                }
                                elseif($item->status == 'maintenance'){
                                    $badge = 'badge-danger';
                                }
                                ?>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($item->status) ?>
                                </span>

                            </td>

                            <td>

                                <div class="table-actions">

                                    <a href="<?= base_url('admin/sepeda/edit/'.$item->id) ?>"
                                       class="btn btn-sm btn-primary">
                                        ✏️ Edit
                                    </a>

                                    <button
                                        onclick="konfirmasiHapus(
                                            '<?= base_url('admin/sepeda/hapus/'.$item->id) ?>',
                                            '<?= addslashes($item->nama) ?>'
                                        )"
                                        class="btn btn-sm btn-danger">
                                        🗑 Hapus
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center">
                                <div class="empty-state">
                                    <h3>🚲</h3>
                                    <p>Belum ada data sepeda.</p>

                                    <a href="<?= base_url('admin/sepeda/tambah') ?>"
                                        class="btn btn-primary">
                                        Tambah Sepeda Pertama
                                    </a>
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