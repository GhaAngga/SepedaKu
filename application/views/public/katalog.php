<div class="section">
    <div class="container">

        <!-- HEADER -->
        <div class="section-header">
            <span class="tag">Katalog</span>
            <h2>Pilih Sepeda Favorit Anda</h2>
            <p>
                Temukan berbagai pilihan sepeda berkualitas sesuai kebutuhan perjalanan Anda.
            </p>
        </div>

        <!-- FILTER -->
        <div class="filter-bar">

            <form id="filter-form" method="GET" action="<?= site_url('katalog'); ?>">

                <div class="filter-row">

                    <div class="filter-group">
                        <label>Kata Kunci</label>
                        <input
                            type="text"
                            name="keyword"
                            value="<?= isset($filter['keyword']) ? $filter['keyword'] : ''; ?>"
                            class="form-control"
                            placeholder="Cari nama sepeda...">
                    </div>

                    <div class="filter-group">
                        <label>Tipe Sepeda</label>
                        <select
                            name="tipe"
                            class="form-control filter-auto-submit">

                            <option value="">Semua Tipe</option>

                            <option value="Mountain Bike"
                                <?= (!empty($filter['tipe']) && $filter['tipe'] == 'Mountain Bike') ? 'selected' : ''; ?>>
                                Mountain Bike
                            </option>

                            <option value="City Bike"
                                <?= (!empty($filter['tipe']) && $filter['tipe'] == 'City Bike') ? 'selected' : ''; ?>>
                                City Bike
                            </option>

                            <option value="Sepeda Lipat"
                                <?= (!empty($filter['tipe']) && $filter['tipe'] == 'Sepeda Lipat') ? 'selected' : ''; ?>>
                                Sepeda Lipat
                            </option>

                            <option value="Road Bike"
                                <?= (!empty($filter['tipe']) && $filter['tipe'] == 'Road Bike') ? 'selected' : ''; ?>>
                                Road Bike
                            </option>

                            <option value="Sepeda Listrik"
                                <?= (!empty($filter['tipe']) && $filter['tipe'] == 'Sepeda Listrik') ? 'selected' : ''; ?>>
                                Sepeda Listrik
                            </option>

                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Harga Minimum</label>

                        <input
                            type="number"
                            name="harga_min"
                            value="<?= isset($filter['harga_min']) ? $filter['harga_min'] : ''; ?>"
                            class="form-control"
                            placeholder="Rp">
                    </div>

                    <div class="filter-group">
                        <label>Harga Maksimum</label>

                        <input
                            type="number"
                            name="harga_max"
                            value="<?= isset($filter['harga_max']) ? $filter['harga_max'] : ''; ?>"
                            class="form-control"
                            placeholder="Rp">
                    </div>

                    <div class="filter-group">
                        <button
                            type="submit"
                            class="btn btn-primary btn-block">
                            Cari
                        </button>
                    </div>

                </div>

            </form>

        </div>

        <!-- HASIL -->
        <div class="mb-3">

            <strong>
                <?= !empty($sepeda) ? count($sepeda) : 0; ?>
            </strong>

            sepeda ditemukan

        </div>

        <?php if (!empty($sepeda)) : ?>

            <div class="grid-4">

                <?php foreach ($sepeda as $s) : ?>

                    <div class="card bike-card">

                        <div class="bike-img">

                            <?php if (!empty($s->foto)) : ?>

                                <img
                                    src="<?= base_url('uploads/sepeda/' . $s->foto); ?>"
                                    alt="<?= $s->nama; ?>">

                            <?php else : ?>

                                <img
                                    src="https://placehold.co/400x250?text=SepedaKu"
                                    alt="<?= $s->nama; ?>">

                            <?php endif; ?>

                            <?php
                            $statusClass = 'status-tersedia';

                            if (!empty($s->status)) {

                                if ($s->status == 'disewa') {
                                    $statusClass = 'status-disewa';
                                }

                                if ($s->status == 'maintenance') {
                                    $statusClass = 'status-maintenance';
                                }
                            }
                            ?>

                            <span class="badge-status <?= $statusClass; ?>">
                                <?= ucfirst($s->status ?? 'tersedia'); ?>
                            </span>

                        </div>

                        <div class="card-body">

                            <div class="bike-name">
                                <?= $s->nama; ?>
                            </div>

                            <div class="bike-type">
                                <?= $s->tipe ?? 'Sepeda'; ?>
                            </div>

                            <?php if (!empty($s->deskripsi)) : ?>

                                <p style="font-size:.85rem;margin:10px 0;">
                                    <?= character_limiter(strip_tags($s->deskripsi), 80); ?>
                                </p>

                            <?php endif; ?>

                            <div class="bike-price">
                                Rp <?= number_format($s->harga_hari, 0, ',', '.'); ?>
                                <span>/hari</span>
                            </div>

                        </div>

                        <div class="card-footer">

                            <div class="table-actions">

                                <a
                                    href="<?= site_url('sepeda/' . $s->id); ?>"
                                    class="btn btn-outline btn-sm">

                                    Detail

                                </a>

                                <?php if (($s->status ?? '') == 'tersedia') : ?>

                                    <button
                                        class="btn btn-primary btn-sm btn-add-cart"
                                        data-id="<?= $s->id; ?>"
                                        data-nama="<?= $s->nama; ?>"
                                        data-harga="<?= $s->harga_hari; ?>"
                                        data-foto="<?= !empty($s->foto)
                                                        ? base_url('uploads/sepeda/' . $s->foto)
                                                        : ''; ?>">

                                        + Keranjang

                                    </button>

                                <?php else : ?>

                                    <button
                                        class="btn btn-secondary btn-sm"
                                        disabled>

                                        Tidak Tersedia

                                    </button>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else : ?>

            <div class="card">

                <div class="card-body text-center">

                    <h3>Tidak Ada Data</h3>

                    <p>
                        Maaf, tidak ditemukan sepeda yang sesuai dengan filter pencarian Anda.
                    </p>

                    <a
                        href="<?= site_url('katalog'); ?>"
                        class="btn btn-primary mt-2">

                        Reset Filter

                    </a>

                </div>

            </div>

        <?php endif; ?>

    </div>
</div>