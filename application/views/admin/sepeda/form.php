<div class="main-content">

    <div class="page-header">
        <h2>
            <?= isset($edit) ? 'Edit Sepeda' : 'Tambah Sepeda' ?>
        </h2>
        <p>
            <?= isset($edit)
                ? 'Perbarui informasi sepeda.'
                : 'Tambahkan sepeda baru ke katalog.' ?>
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <form
                action="<?= isset($edit)
                    ? base_url('admin/update_sepeda/'.$sepeda->id)
                    : base_url('admin/simpan_sepeda') ?>"
                method="POST"
                enctype="multipart/form-data">

                <div class="grid-2">

                    <!-- Nama -->
                    <div class="form-group">
                        <label class="form-label">
                            Nama Sepeda *
                        </label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            required
                            value="<?= isset($sepeda) ? $sepeda->nama : '' ?>">
                    </div>

                    <!-- Tipe -->
                    <div class="form-group">
                        <label class="form-label">
                            Tipe *
                        </label>
                        <select
                            name="tipe"
                            class="form-control"
                            required>

                            <option value="">Pilih Tipe</option>

                            <?php
                            $tipe_list = [
                                'Mountain Bike',
                                'Road Bike',
                                'City Bike',
                                'BMX',
                                'Hybrid',
                                'Sepeda Listrik'
                            ];

                            foreach($tipe_list as $tipe):
                            ?>
                            <option
                                value="<?= $tipe ?>"
                                <?= isset($sepeda) && $sepeda->tipe == $tipe ? 'selected' : '' ?>>
                                <?= $tipe ?>
                            </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label class="form-label">
                        Deskripsi
                    </label>
                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="form-control"><?= isset($sepeda) ? $sepeda->deskripsi : '' ?></textarea>
                </div>

                <div class="grid-3">

                    <!-- Ukuran Frame -->
                    <div class="form-group">
                        <label class="form-label">
                            Ukuran Frame
                        </label>
                        <input
                            type="text"
                            name="ukuran_frame"
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->ukuran_frame : '' ?>">
                    </div>

                    <!-- Berat Max -->
                    <div class="form-group">
                        <label class="form-label">
                            Berat Maksimum (kg)
                        </label>
                        <input
                            type="number"
                            name="berat_max"
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->berat_max : '' ?>">
                    </div>

                    <!-- Gear -->
                    <div class="form-group">
                        <label class="form-label">
                            Jumlah Gear
                        </label>
                        <input
                            type="number"
                            name="jumlah_gear"
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->jumlah_gear : '' ?>">
                    </div>

                </div>

                <div class="grid-3">

                    <!-- Harga Jam -->
                    <div class="form-group">
                        <label class="form-label">
                            Harga / Jam
                        </label>
                        <input
                            type="number"
                            name="harga_jam"
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->harga_jam : '' ?>">
                    </div>

                    <!-- Harga Hari -->
                    <div class="form-group">
                        <label class="form-label">
                            Harga / Hari *
                        </label>
                        <input
                            type="number"
                            name="harga_hari"
                            required
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->harga_hari : '' ?>">
                    </div>

                    <!-- Harga Minggu -->
                    <div class="form-group">
                        <label class="form-label">
                            Harga / Minggu
                        </label>
                        <input
                            type="number"
                            name="harga_minggu"
                            class="form-control"
                            value="<?= isset($sepeda) ? $sepeda->harga_minggu : '' ?>">
                    </div>

                </div>

                <!-- Kondisi -->
                <div class="form-group">
                    <label class="form-label">
                        Kondisi
                    </label>

                    <select
                        name="kondisi"
                        class="form-control">

                        <option value="Sangat Baik"
                            <?= isset($sepeda) && $sepeda->kondisi == 'Sangat Baik' ? 'selected' : '' ?>>
                            Sangat Baik
                        </option>

                        <option value="Baik"
                            <?= isset($sepeda) && $sepeda->kondisi == 'Baik' ? 'selected' : '' ?>>
                            Baik
                        </option>

                        <option value="Cukup"
                            <?= isset($sepeda) && $sepeda->kondisi == 'Cukup' ? 'selected' : '' ?>>
                            Cukup
                        </option>

                    </select>
                </div>

                <!-- Fasilitas -->
                <div class="form-group">

                    <label class="form-label">
                        Fasilitas
                    </label>

                    <?php
                    $selected = [];

                    if(isset($sepeda) && !empty($sepeda->fasilitas)){
                        $selected = explode(',', $sepeda->fasilitas);
                    }

                    $fasilitas = [
                        'Helm',
                        'Kunci',
                        'Lampu',
                        'Keranjang',
                        'Botol Minum',
                        'Jas Hujan'
                    ];

                    foreach($fasilitas as $f):
                    ?>

                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="<?= $f ?>"
                            <?= in_array($f,$selected) ? 'checked' : '' ?>>
                        <label><?= $f ?></label>
                    </div>

                    <?php endforeach; ?>

                </div>

                <div class="grid-2">

                    <!-- Status -->
                    <div class="form-group">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="tersedia"
                                <?= isset($sepeda) && $sepeda->status == 'tersedia' ? 'selected' : '' ?>>
                                Tersedia
                            </option>

                            <option value="disewa"
                                <?= isset($sepeda) && $sepeda->status == 'disewa' ? 'selected' : '' ?>>
                                Sedang Disewa
                            </option>

                            <option value="maintenance"
                                <?= isset($sepeda) && $sepeda->status == 'maintenance' ? 'selected' : '' ?>>
                                Maintenance
                            </option>

                        </select>

                    </div>

                    <!-- Foto -->
                    <div class="form-group">

                        <label class="form-label">
                            Foto Utama
                        </label>

                        <input
                            type="file"
                            name="foto_utama"
                            class="form-control"
                            accept="image/*">

                    </div>

                </div>

                <?php if(isset($sepeda) && !empty($sepeda->foto_utama)): ?>

                <div class="mb-3">
                    <img
                        src="<?= base_url('uploads/sepeda/'.$sepeda->foto_utama) ?>"
                        alt="<?= $sepeda->nama ?>"
                        style="
                            max-width:220px;
                            border-radius:12px;
                            box-shadow:0 4px 12px rgba(0,0,0,.1);
                        ">
                </div>

                <?php endif; ?>

                <hr style="margin:25px 0;">

                <div class="flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        💾
                        <?= isset($edit)
                            ? 'Update Sepeda'
                            : 'Simpan Sepeda' ?>

                    </button>

                    <a
                        href="<?= base_url('admin/sepeda') ?>"
                        class="btn btn-outline">

                        ← Kembali

                    </a>

                </div>

            </form>

        </div>
    </div>

</div>