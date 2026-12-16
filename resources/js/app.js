import './bootstrap';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
window.Alpine = Alpine;

Alpine.plugin(focus);
Alpine.start();

// Progressive-enhancement AJAX cart actions (zero full-page reloads)
const formatVnd = (amount) => `${new Intl.NumberFormat('vi-VN').format(Math.round(amount))} ₫`;

const showToast = (message, isError = false) => {
    const root = document.getElementById('zad-toast-root');
    if (!root || !message) return;

    const toast = document.createElement('div');
    toast.className = isError
        ? 'pointer-events-auto flex items-center gap-2 rounded-full border border-red-200 bg-zad-accentSoft px-4 py-2.5 text-xs sm:text-sm font-semibold text-zad-accent shadow-lg transition-all duration-200'
        : 'pointer-events-auto flex items-center gap-2 rounded-full bg-zad-ink px-4 py-2.5 text-xs sm:text-sm font-medium text-white shadow-lg transition-all duration-200';
    toast.innerHTML = `<span class="h-2 w-2 rounded-full shrink-0 ${isError ? 'bg-zad-accent' : 'bg-zad-teal'}"></span><span></span>`;
    toast.querySelector('span:last-child').textContent = message;

    root.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(6px)';
        setTimeout(() => toast.remove(), 220);
    }, 2600);
};

const syncBadges = (count) => {
    document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
        badge.textContent = String(count);
        badge.classList.toggle('hidden', count <= 0);
        if (count > 0) {
            badge.classList.add('scale-110');
            setTimeout(() => badge.classList.remove('scale-110'), 180);
        }
    });
};

document.addEventListener('click', (event) => {
    const stepBtn = event.target.closest('[data-qty-step]');
    if (!stepBtn) return;

    const form = stepBtn.closest('form[data-ajax-cart="update"]');
    const input = form?.querySelector('input[name="quantity"]');
    if (!form || !input) return;

    const step = Number(stepBtn.dataset.qtyStep || 0);
    const min = Number(input.min || 1);
    const max = input.max ? Number(input.max) : Number.MAX_SAFE_INTEGER;
    const next = Math.min(max, Math.max(min, (Number(input.value) || min) + step));
    if (next === Number(input.value)) return;

    input.value = String(next);
    form.requestSubmit();
});

document.addEventListener('change', (event) => {
    const input = event.target.closest('form[data-ajax-cart="update"] input[name="quantity"]');
    if (!input) return;
    input.closest('form')?.requestSubmit();
});

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-ajax-cart]');
    if (!form || typeof window.fetch !== 'function') return;

    event.preventDefault();
    const actionType = form.dataset.ajaxCart;
    const submitBtn = form.querySelector('button[type="submit"], button:not([type])');
    if (submitBtn) submitBtn.disabled = true;

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(form),
            credentials: 'same-origin',
        });

        if (res.status === 401) {
            showToast('Vui lòng đăng nhập để mua hàng.', true);
            setTimeout(() => { window.location.href = '/login'; }, 650);
            return;
        }

        const data = await res.json().catch(() => ({}));
        if (!res.ok || data.ok === false) {
            showToast(data.message || 'Không thể cập nhật giỏ hàng.', true);
            return;
        }

        if (typeof data.cart_count === 'number') {
            syncBadges(data.cart_count);
        }

        if (typeof data.cart_total === 'number') {
            document.querySelectorAll('[data-cart-total]').forEach((el) => {
                el.textContent = formatVnd(data.cart_total);
            });
        }

        if (actionType === 'add' && submitBtn) {
            const origHtml = submitBtn.innerHTML;
            submitBtn.classList.add('!bg-[#0F766E]');
            if (submitBtn.textContent.trim() === '') {
                submitBtn.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>';
            }
            setTimeout(() => {
                submitBtn.classList.remove('!bg-[#0F766E]');
                submitBtn.innerHTML = origHtml;
            }, 900);
        }

        if (actionType === 'update' && data.item_id && typeof data.line_total === 'number') {
            document.querySelectorAll(`[data-line-total="${data.item_id}"]`).forEach((el) => {
                el.textContent = formatVnd(data.line_total);
            });
        }

        if (actionType === 'remove' && data.item_id) {
            const row = document.querySelector(`[data-cart-row="${data.item_id}"]`);
            if (row) {
                row.style.opacity = '0';
                row.style.transform = 'translateX(12px)';
                setTimeout(() => row.remove(), 200);
            }
            if (data.cart_count === 0) {
                setTimeout(() => window.location.reload(), 240);
            }
        }

        showToast(data.message || 'Đã cập nhật giỏ hàng.');
    } catch {
        form.submit();
    } finally {
        if (submitBtn) submitBtn.disabled = false;
    }
});
