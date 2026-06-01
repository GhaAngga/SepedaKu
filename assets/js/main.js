/**
 * SepedaKu - Main JavaScript
 * Fitur: navbar, cart, booking form, filter, alerts auto-close
 */

// =============================================
// DOM Ready
// =============================================
document.addEventListener('DOMContentLoaded', function () {
    initNavbar();
    initAlerts();
    initBookingForm();
    initCartSystem();
    initPaymentMethod();
    initFilterForm();
    initSidebar();
    initPriceCalculator();
});

// =============================================
// NAVBAR - Hamburger menu
// =============================================
function initNavbar() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu   = document.querySelector('.navbar-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('open');
            hamburger.classList.toggle('active');
        });
        // Tutup jika klik di luar
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
            }
        });
    }
}

// =============================================
// ALERTS - Auto close setelah 5 detik
// =============================================
function initAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity .4s';
            setTimeout(() => alert.remove(), 400);
        }, 5000);

        // Tombol close (opsional)
        const closeBtn = alert.querySelector('.alert-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => alert.remove());
        }
    });
}

// =============================================
// SIDEBAR Admin/Penyewa - Toggle mobile
// =============================================
function initSidebar() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar       = document.querySelector('.sidebar');
    const overlay       = document.querySelector('.sidebar-overlay');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }
}

// =============================================
// BOOKING FORM - Hitung durasi & total otomatis
// =============================================
function initBookingForm() {
    const tglSewa    = document.getElementById('tanggal_sewa');
    const tglKembali = document.getElementById('tanggal_kembali');
    const durasiEl   = document.getElementById('durasi_info');

    if (!tglSewa || !tglKembali) return;

    // Set min tanggal = hari ini
    const today = new Date().toISOString().split('T')[0];
    tglSewa.min    = today;
    tglKembali.min = today;

    function hitungDurasi() {
        if (!tglSewa.value || !tglKembali.value) return;
        const sewa    = new Date(tglSewa.value);
        const kembali = new Date(tglKembali.value);
        if (kembali <= sewa) {
            const next = new Date(sewa);
            next.setDate(next.getDate() + 1);
            tglKembali.value = next.toISOString().split('T')[0];
            kembali.setDate(kembali.getDate() + 1);
        }
        const durasi = Math.ceil((kembali - sewa) / 86400000);
        if (durasiEl) durasiEl.textContent = durasi + ' hari';
        recalcTotal();
    }

    tglSewa.addEventListener('change', () => {
        tglKembali.min = tglSewa.value;
        hitungDurasi();
    });
    tglKembali.addEventListener('change', hitungDurasi);
}

// =============================================
// PRICE CALCULATOR - Update total di form booking
// =============================================
function initPriceCalculator() {
    const totalEl = document.getElementById('total_biaya');
    if (!totalEl) return;
    recalcTotal();
}

function recalcTotal() {
    const totalEl    = document.getElementById('total_biaya');
    const tglSewa    = document.getElementById('tanggal_sewa');
    const tglKembali = document.getElementById('tanggal_kembali');
    const sepedaSelect = document.getElementById('sepeda_ids');

    if (!totalEl || !tglSewa || !tglKembali || !sepedaSelect) return;

    if (!tglSewa.value || !tglKembali.value) return;

    const sewa    = new Date(tglSewa.value);
    const kembali = new Date(tglKembali.value);
    const durasi  = Math.max(1, Math.ceil((kembali - sewa) / 86400000));

    // Ambil harga dari data attribute option yang dipilih
    let totalHarga = 0;
    const selectedOptions = Array.from(sepedaSelect.selectedOptions);
    selectedOptions.forEach(opt => {
        const harga = parseInt(opt.getAttribute('data-harga') || 0);
        totalHarga += harga * durasi;
    });

    // Jika pakai checkbox
    const checkboxes = document.querySelectorAll('input[name="sepeda_ids[]"]:checked');
    checkboxes.forEach(cb => {
        const harga = parseInt(cb.getAttribute('data-harga') || 0);
        totalHarga += harga * durasi;
    });

    totalEl.textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
}

// Pasang event listener untuk checkbox sepeda
document.addEventListener('change', function(e) {
    if (e.target.name === 'sepeda_ids[]' || e.target.id === 'sepeda_ids') {
        recalcTotal();
    }
});

// =============================================
// CART SYSTEM - Keranjang berbasis LocalStorage
// =============================================
function initCartSystem() {
    const addBtns  = document.querySelectorAll('.btn-add-cart');
    const cartEl   = document.getElementById('cart-list');
    if (!addBtns.length && !cartEl) return;

    renderCart();

    addBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const id    = btn.getAttribute('data-id');
            const nama  = btn.getAttribute('data-nama');
            const harga = parseInt(btn.getAttribute('data-harga'));
            const foto  = btn.getAttribute('data-foto') || '';
            addToCart({ id, nama, harga, foto });
            showToast('✅ ' + nama + ' ditambahkan ke keranjang!');
        });
    });
}

function getCart() {
    return JSON.parse(localStorage.getItem('sepedaku_cart') || '[]');
}

function saveCart(cart) {
    localStorage.setItem('sepedaku_cart', JSON.stringify(cart));
    updateCartBadge();
}

function addToCart(item) {
    const cart = getCart();
    const exists = cart.find(i => i.id === item.id);
    if (exists) {
        showToast('⚠️ Sepeda ini sudah di keranjang!');
        return;
    }
    cart.push(item);
    saveCart(cart);
    renderCart();
}

function removeFromCart(id) {
    let cart = getCart();
    cart = cart.filter(i => i.id !== id);
    saveCart(cart);
    renderCart();
}

function renderCart() {
    const cartEl = document.getElementById('cart-list');
    if (!cartEl) return;

    const cart = getCart();
    if (cart.length === 0) {
        cartEl.innerHTML = '<p class="text-center" style="color:var(--gray);padding:32px 0">Keranjang kosong. Pilih sepeda dari katalog!</p>';
        updateCartTotal(0);
        return;
    }

    let html   = '';
    let total  = 0;

    cart.forEach(item => {
        const fotoSrc = item.foto ? item.foto : 'https://placehold.co/80x60?text=Sepeda';
        html += `
        <div class="cart-item" id="cart-item-${item.id}">
          <img src="${fotoSrc}" alt="${item.nama}">
          <div class="info">
            <div class="name">${item.nama}</div>
            <div class="price">Rp ${item.harga.toLocaleString('id-ID')} / hari</div>
          </div>
          <button class="btn btn-sm btn-danger" onclick="removeFromCart('${item.id}')">✕</button>
        </div>`;
        total += item.harga;
    });

    cartEl.innerHTML = html;
    updateCartTotal(total);

    // Isi hidden inputs untuk form booking
    const hiddenContainer = document.getElementById('cart-hidden-inputs');
    if (hiddenContainer) {
        hiddenContainer.innerHTML = cart.map(i =>
            `<input type="hidden" name="sepeda_ids[]" value="${i.id}">`
        ).join('');
    }
}

function updateCartTotal(total) {
    const totalEl = document.getElementById('cart-total');
    if (totalEl) totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID') + ' / hari';
}

function updateCartBadge() {
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        const cart = getCart();
        badge.textContent = cart.length;
        badge.style.display = cart.length > 0 ? 'flex' : 'none';
    }
}

// Clear cart setelah booking berhasil
function clearCart() {
    localStorage.removeItem('sepedaku_cart');
    updateCartBadge();
}

// =============================================
// PAYMENT METHOD - Pilih metode pembayaran
// =============================================
function initPaymentMethod() {
    const methods = document.querySelectorAll('.payment-method');
    methods.forEach(method => {
        method.addEventListener('click', () => {
            methods.forEach(m => m.classList.remove('selected'));
            method.classList.add('selected');
            const radio = method.querySelector('input[type=radio]');
            if (radio) radio.checked = true;

            // Tampil/sembunyikan field upload bukti
            const selected = radio ? radio.value : '';
            const uploadField = document.getElementById('bukti-upload-field');
            if (uploadField) {
                uploadField.style.display = selected === 'tunai' ? 'none' : 'block';
            }
        });
    });
}

// =============================================
// FILTER FORM - Auto submit saat pilih filter
// =============================================
function initFilterForm() {
    const filterForm   = document.getElementById('filter-form');
    const filterSelects= document.querySelectorAll('.filter-auto-submit');

    filterSelects.forEach(select => {
        select.addEventListener('change', () => {
            if (filterForm) filterForm.submit();
        });
    });
}

// =============================================
// TOAST NOTIFICATION
// =============================================
function showToast(msg, type = 'success') {
    const colors = { success: '#27ae60', error: '#e74c3c', info: '#3498db' };
    const toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.cssText = `
        position:fixed; bottom:24px; right:24px; z-index:9999;
        background:${colors[type] || colors.success}; color:#fff;
        padding:14px 24px; border-radius:10px;
        box-shadow:0 8px 30px rgba(0,0,0,.2); font-family:Poppins,sans-serif;
        font-size:.9rem; font-weight:500; animation:slideUp .3s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = '.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}

// =============================================
// KONFIRMASI HAPUS
// =============================================
function konfirmasiHapus(url, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus "' + nama + '"?\nTindakan ini tidak dapat dibatalkan.')) {
        window.location.href = url;
    }
}

// =============================================
// CETAK INVOICE
// =============================================
function cetakInvoice() {
    window.print();
}

// CSS animation untuk toast
const style = document.createElement('style');
style.textContent = `
  @keyframes slideUp { from { transform: translateY(20px); opacity:0; } to { transform: translateY(0); opacity:1; } }
`;
document.head.appendChild(style);