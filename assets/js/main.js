

'use strict';

const BASE_URL = window.BASE_URL || '/mob-store/';

document.addEventListener('DOMContentLoaded', function () {
    initSlider();
    initNav();
    initTabs();
    initGallery();
    initQtyButtons();
    initCartActions();
    initWishlistActions();
    initPaymentOptions();
    initFilters();
    initSortChange();
    initFormValidation();
    initAlertDismiss();
    initLazyImages();
});

function initSlider() {
    const track  = document.querySelector('.slider-track');
    const slides = document.querySelectorAll('.slide');
    const dotsEl = document.querySelector('.slider-dots');
    if (!track || slides.length === 0) return;

    let current = 0;
    let timer;
    const total = slides.length;

    if (dotsEl) {
        slides.forEach((_, i) => {
            const d = document.createElement('button');
            d.className = 'slider-dot' + (i === 0 ? ' active' : '');
            d.setAttribute('aria-label', 'Slide ' + (i + 1));
            d.addEventListener('click', () => goTo(i));
            dotsEl.appendChild(d);
        });
    }

    function goTo(n) {
        current = (n + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;
        document.querySelectorAll('.slider-dot').forEach((d, i) => {
            d.classList.toggle('active', i === current);
        });
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }
    function startAuto() { timer = setInterval(next, 4500); }
    function stopAuto()  { clearInterval(timer); }

    document.querySelector('.slider-next')?.addEventListener('click', () => { stopAuto(); next(); startAuto(); });
    document.querySelector('.slider-prev')?.addEventListener('click', () => { stopAuto(); prev(); startAuto(); });

    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) { stopAuto(); diff > 0 ? next() : prev(); startAuto(); }
    });

    startAuto();
}

function initNav() {
    const toggle = document.getElementById('menuToggle');
    const nav    = document.getElementById('mainNav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', () => {
        nav.classList.toggle('open');
        toggle.classList.toggle('open');
    });

    document.addEventListener('click', e => {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) {
            nav.classList.remove('open');
            toggle.classList.remove('open');
        }
    });
}

function initTabs() {
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(target)?.classList.add('active');
        });
    });
}

function initGallery() {
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const main   = document.querySelector('#mainGalleryImg');
    if (!main) return;

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.src;
            thumbs.forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
        });
    });
}

function initQtyButtons() {
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const input   = btn.closest('.qty-wrap').querySelector('.qty-input');
            const max     = parseInt(input.dataset.max || 99);
            let   val     = parseInt(input.value) || 1;
            if (btn.dataset.action === 'plus')  val = Math.min(val + 1, max);
            if (btn.dataset.action === 'minus') val = Math.max(val - 1, 1);
            input.value = val;
        });
    });
}

function initCartActions() {

    document.querySelectorAll('.js-add-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const pid = this.dataset.productId;
            const qty = document.getElementById('productQty')?.value || 1;
            addToCart(pid, qty, this);
        });
    });

    document.querySelectorAll('.js-remove-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const cartId = this.dataset.cartId;
            if (confirm('Remove this item from cart?')) {
                removeFromCart(cartId, this.closest('tr'));
            }
        });
    });

    document.querySelectorAll('.cart-qty-input').forEach(input => {
        let debounce;
        input.addEventListener('change', function () {
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                updateCartQty(this.dataset.cartId, this.value);
            }, 400);
        });
    });
}

function addToCart(productId, quantity, btn) {
    const original = btn ? btn.textContent : '';
    if (btn) { btn.classList.add('btn-loading'); btn.disabled = true; }

    fetch(BASE_URL + 'ajax/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&product_id=${productId}&quantity=${quantity}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast(data.message || 'Added to cart!', 'success');
        } else {
            showToast(data.message || 'Failed to add item.', 'error');
        }
    })
    .catch(() => showToast('Network error. Please try again.', 'error'))
    .finally(() => {
        if (btn) { btn.classList.remove('btn-loading'); btn.disabled = false; btn.textContent = original; }
    });
}

function removeFromCart(cartId, rowEl) {
    fetch(BASE_URL + 'ajax/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=remove&cart_id=${cartId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            rowEl?.remove();
            updateCartBadge(data.cart_count);
            updateCartTotals(data);
            showToast('Item removed.', 'success');
            if (data.cart_count === 0) location.reload();
        }
    });
}

function updateCartQty(cartId, qty) {
    fetch(BASE_URL + 'ajax/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&cart_id=${cartId}&quantity=${qty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            updateCartTotals(data);
        }
    });
}

function updateCartBadge(count) {
    document.querySelectorAll('#cartBadge, .cart-badge').forEach(el => {
        el.textContent = count;
        el.style.display = count > 0 ? 'grid' : 'none';
    });
}

function updateCartTotals(data) {
    if (data.subtotal !== undefined) {
        document.getElementById('cartSubtotal')?.textContent && (document.getElementById('cartSubtotal').textContent = '₹' + parseFloat(data.subtotal).toFixed(2));
        document.getElementById('cartTotal')?.textContent && (document.getElementById('cartTotal').textContent = '₹' + parseFloat(data.total).toFixed(2));
    }
}

function initWishlistActions() {
    document.querySelectorAll('.js-wishlist').forEach(btn => {
        btn.addEventListener('click', function () {
            const pid = this.dataset.productId;
            toggleWishlist(pid, this);
        });
    });
}

function toggleWishlist(productId, btn) {
    fetch(BASE_URL + 'ajax/wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (btn) btn.classList.toggle('active', data.in_wishlist);
            showToast(data.message, 'success');
        } else {
            if (data.redirect) window.location.href = data.redirect;
            else showToast(data.message || 'Failed.', 'error');
        }
    });
}

function initPaymentOptions() {
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.addEventListener('click', function () {
            document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            const radio = this.querySelector('input[type=radio]');
            if (radio) radio.checked = true;
        });
    });
}

function initFilters() {
    const form = document.getElementById('filterForm');
    if (!form) return;

    form.querySelectorAll('input[type=checkbox], select').forEach(el => {
        el.addEventListener('change', () => form.submit());
    });
}

function initSortChange() {
    const sort = document.getElementById('sortSelect');
    if (sort) {
        sort.addEventListener('change', () => {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sort.value);
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        });
    }
}

window.buyNow = function(productId) {
    showLoading();
    fetch(BASE_URL + 'ajax/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&product_id=${productId}&quantity=1`
    })
    .then(() => { window.location.href = BASE_URL + 'checkout.php'; })
    .catch(() => { hideLoading(); showToast('Error. Please try again.', 'error'); });
};

window.redirectToPaypal = function(orderId, amount) {
    if (confirm(`You will be redirected to PayPal to pay ₹${amount}.\n\nClick OK to continue.`)) {
        showLoading();
        window.location.href = BASE_URL + 'paypal.php?order_id=' + orderId;
    }
};

function initFormValidation() {
    document.querySelectorAll('form.validate').forEach(form => {
        form.addEventListener('submit', function (e) {
            let valid = true;
            this.querySelectorAll('[required]').forEach(field => {
                const err = field.nextElementSibling;
                if (!field.value.trim()) {
                    field.classList.add('error');
                    if (err && err.classList.contains('error-msg')) err.textContent = 'This field is required.';
                    valid = false;
                } else {
                    field.classList.remove('error');
                    if (err && err.classList.contains('error-msg')) err.textContent = '';
                }

                if (field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
                    field.classList.add('error');
                    if (err && err.classList.contains('error-msg')) err.textContent = 'Enter a valid email address.';
                    valid = false;
                }

                if (field.type === 'tel' && field.value && !/^[6-9]\d{9}$/.test(field.value.replace(/\s/g, ''))) {
                    field.classList.add('error');
                    if (err && err.classList.contains('error-msg')) err.textContent = 'Enter a valid 10-digit phone number.';
                    valid = false;
                }
            });
            if (!valid) e.preventDefault();
        });
    });
}

function showToast(message, type = 'info', duration = 3500) {
    const existing = document.getElementById('toastContainer');
    const container = existing || (() => {
        const el = document.createElement('div');
        el.id = 'toastContainer';
        el.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
        document.body.appendChild(el);
        return el;
    })();

    const toast = document.createElement('div');
    const colors = { success: '#22c55e', error: '#dc2626', info: '#e85d04' };
    toast.style.cssText = `
        background:${colors[type] || colors.info};
        color:white;
        padding:12px 20px;
        border-radius:6px;
        font-size:0.88rem;
        font-weight:600;
        font-family:'Poppins',sans-serif;
        box-shadow:0 4px 12px rgba(0,0,0,.2);
        max-width:320px;
        animation:slideInRight .25s ease;
        display:flex;align-items:center;gap:8px;
        cursor:pointer;
    `;
    toast.innerHTML = `<i class="fa fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle'}"></i> ${message}`;
    toast.addEventListener('click', () => toast.remove());
    container.appendChild(toast);

    setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .3s'; setTimeout(() => toast.remove(), 300); }, duration);
}

function showLoading() { document.querySelector('.loading-overlay')?.classList.add('show'); }
function hideLoading() { document.querySelector('.loading-overlay')?.classList.remove('show'); }

function initAlertDismiss() {
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('.alert-bar,.alert')?.remove());
    });

    setTimeout(() => {
        document.querySelectorAll('.alert-bar').forEach(a => {
            a.style.transition = 'opacity .4s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 400);
        });
    }, 5000);
}

function initLazyImages() {
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    const img = e.target;
                    if (img.dataset.src) { img.src = img.dataset.src; delete img.dataset.src; }
                    observer.unobserve(img);
                }
            });
        });
        document.querySelectorAll('img[data-src]').forEach(img => observer.observe(img));
    }
}

const styleSheet = document.createElement('style');
styleSheet.textContent = `
@keyframes slideInRight {
    from { transform: translateX(40px); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
`;
document.head.appendChild(styleSheet);
