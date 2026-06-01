<div class="section">
    <div class="container">

        <div class="page-header mb-3">
            <h2>Form Booking Sepeda</h2>
            <p>Lengkapi data penyewaan dan pilih sepeda yang ingin disewa.</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('booking/proses'); ?>" method="POST">

            <div class="booking-layout">

                <!-- FORM KIRI -->
                <div>

                    <div class="card">
                        <div class="card-body">

                            <h3 class="mb-3">Data Penyewa</h3>

                            <div class="form-group">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    name="nama_penyewa"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Nomor WhatsApp
                                </label>
                                <input
                                    type="text"
                                    name="no_whatsapp"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                    required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Alamat Lengkap
                                </label>
                                <textarea
                                    name="alamat"
                                    class="form-control"
                                    rows="4"
                                    required></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">

                            <h3 class="mb-3">Jadwal Penyewaan</h3>

                            <div class="grid-2">

                                <div class="form-group">
                                    <label class="form-label">
                                        Tanggal Sewa
                                    </label>

                                    <input
                                        type="date"
                                        id="tanggal_sewa"
                                        name="tanggal_sewa"
                                        class="form-control"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Tanggal Kembali
                                    </label>

                                    <input
                                        type="date"
                                        id="tanggal_kembali"
                                        name="tanggal_kembali"
                                        class="form-control"
                                        required>
                                </div>

                            </div>

                            <div class="alert alert-info mt-2">
                                Durasi Sewa:
                                <strong id="durasi_info">0 hari</strong>
                            </div>

                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">

                            <h3 class="mb-3">
                                Pilih Sepeda
                            </h3>

                            <?php if(!empty($sepeda)): ?>

                                <div class="grid-2">

                                    <?php foreach($sepeda as $s): ?>

                                        <div class="card">

                                            <div class="card-body">

                                                <div class="form-check">

                                                    <input
                                                        type="checkbox"
                                                        name="sepeda_ids[]"
                                                        value="<?= $s->id; ?>"
                                                        data-harga="<?= $s->harga_hari; ?>"

                                                        <?php if(
                                                            isset($selected_id)
                                                            && $selected_id == $s->id
                                                        ): ?>
                                                            checked
                                                        <?php endif; ?>
                                                    >

                                                    <strong>
                                                        <?= $s->nama; ?>
                                                    </strong>

                                                </div>

                                                <p class="mt-1">
                                                    <?= $s->tipe ?? 'Sepeda'; ?>
                                                </p>

                                                <div class="bike-price">
                                                    Rp <?= number_format($s->harga_hari,0,',','.'); ?>
                                                    <span>/hari</span>
                                                </div>

                                            </div>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            <?php else: ?>

                                <div class="alert alert-warning">
                                    Tidak ada sepeda tersedia saat ini.
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">

                            <h3 class="mb-3">
                                Catatan Tambahan
                            </h3>

                            <div class="form-group">
                                <textarea
                                    name="catatan"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- SIDEBAR KANAN -->
                <div>

                    <div class="summary-box">

                        <h3 class="mb-2">
                            Ringkasan Booking
                        </h3>

                        <div class="summary-row">
                            <span>Status</span>
                            <span class="badge badge-warning">
                                Menunggu
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Durasi</span>
                            <strong id="durasi_info_sidebar">
                                -
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Total Estimasi</span>
                            <strong
                                id="total_biaya"
                                class="summary-total">
                                Rp 0
                            </strong>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-block btn-lg mt-3">
                            Lanjut ke Pembayaran
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('change', function(){

    const sewa = document.getElementById('tanggal_sewa').value;
    const kembali = document.getElementById('tanggal_kembali').value;

    if(sewa && kembali){

        const tgl1 = new Date(sewa);
        const tgl2 = new Date(kembali);

        let durasi = Math.ceil(
            (tgl2 - tgl1) / (1000 * 60 * 60 * 24)
        );

        if(durasi < 1){
            durasi = 1;
        }

        document.getElementById('durasi_info').innerText =
            durasi + ' hari';

        document.getElementById('durasi_info_sidebar').innerText =
            durasi + ' hari';

        let total = 0;

        document
            .querySelectorAll('input[name="sepeda_ids[]"]:checked')
            .forEach(function(item){

                total +=
                    parseInt(item.dataset.harga) * durasi;
            });

        document.getElementById('total_biaya').innerText =
            'Rp ' + total.toLocaleString('id-ID');
    }
});
</script>