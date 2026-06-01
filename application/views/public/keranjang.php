<!-- Breadcrumb -->
<section class="section-sm">
    <div class="container">
        <p style="color:var(--gray);">
            <a href="<?= base_url() ?>">Beranda</a> /
            <span>Keranjang</span>
        </p>
    </div>
</section>

<!-- Keranjang -->
<section class="section">
    <div class="container">

        <div class="section-header">
            <span class="tag">Keranjang Sewa</span>
            <h2>Keranjang Sepeda Anda</h2>
            <p>
                Periksa kembali sepeda yang ingin disewa sebelum melanjutkan ke proses pemesanan.
            </p>
        </div>

        <div class="booking-layout">

            <!-- Daftar Keranjang -->
            <div>
                <div class="card">
                    <div class="card-body">

                        <h3 class="mb-2">Daftar Sepeda</h3>

                        <!-- Akan diisi otomatis oleh main.js -->
                        <div id="cart-list"></div>

                    </div>
                </div>
            </div>

            <!-- Ringkasan -->
            <div>

                <div class="summary-box">

                    <h3 class="mb-2">Ringkasan Sewa</h3>

                    <div class="summary-row">
                        <span>Total Per Hari</span>
                        <strong id="cart-total">Rp 0</strong>
                    </div>

                    <div class="summary-row">
                        <span>Jumlah Sepeda</span>
                        <strong id="cart-count">0</strong>
                    </div>

                    <hr style="margin:15px 0">

                    <form action="<?= base_url('booking') ?>" method="get">

                        <!-- Hidden input otomatis dari JS -->
                        <div id="cart-hidden-inputs"></div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            🚲 Lanjut Booking
                        </button>

                    </form>

                    <a href="<?= base_url('katalog') ?>"
                       class="btn btn-outline btn-block mt-2">
                        ← Tambah Sepeda Lagi
                    </a>

                    <button type="button"
                            class="btn btn-danger btn-block mt-2"
                            onclick="hapusSemuaKeranjang()">
                        🗑 Kosongkan Keranjang
                    </button>

                </div>

            </div>

        </div>

    </div>
</section>

<script>
function hapusSemuaKeranjang() {

    if (!confirm('Yakin ingin mengosongkan seluruh keranjang?')) {
        return;
    }

    localStorage.removeItem('sepedaku_cart');

    const cartList = document.getElementById('cart-list');
    const totalEl  = document.getElementById('cart-total');
    const countEl  = document.getElementById('cart-count');

    if(cartList){
        cartList.innerHTML =
            '<p class="text-center" style="padding:30px;color:#888;">Keranjang kosong.</p>';
    }

    if(totalEl){
        totalEl.textContent = 'Rp 0';
    }

    if(countEl){
        countEl.textContent = '0';
    }

    if(typeof updateCartBadge === 'function'){
        updateCartBadge();
    }
}

document.addEventListener('DOMContentLoaded', function(){

    const cart = JSON.parse(
        localStorage.getItem('sepedaku_cart') || '[]'
    );

    const countEl = document.getElementById('cart-count');

    if(countEl){
        countEl.textContent = cart.length;
    }

});
</script>