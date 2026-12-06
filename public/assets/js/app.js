document.addEventListener('DOMContentLoaded', () => {
    const endpoint = '/brodin-ordering-system/src/Actions/cart/update_cart.php';
    const navCount = document.getElementById('nav-cart-count');
    const toastEl  = document.getElementById('cartToast');
    const toast    = toastEl ? new bootstrap.Toast(toastEl, { delay: 1800 }) : null;

    // Add item from Menu
document.querySelectorAll('.btn-add-cart').forEach(btn => {
    btn.addEventListener('click', async () => {
        const foodId   = btn.dataset.foodId;
        const card     = btn.closest('.card-body');
        const qtyInput = card ? card.querySelector('.dish-qty-input') : null;
        const qty      = qtyInput ? Math.max(1, parseInt(qtyInput.value, 10) || 1) : 1;

        const body = new URLSearchParams({ action: 'add', food_id: foodId, qty });
        const res  = await fetch(endpoint, { method: 'POST', body });
        const data = await res.json();

        if (data.redirect) {
            window.location.href = '/brodin-ordering-system/public/login.php';
            return;
        }
        if (data.success) {
            if (navCount) navCount.textContent = data.cartCount;
            if (toast) toast.show();
        }
    });
});

    // Update quantity in Cart
    document.querySelectorAll('.cart-qty-input').forEach(input => {
        input.addEventListener('change', async () => {
            const foodId = input.dataset.foodId;
            const qty = Math.max(1, parseInt(input.value, 10) || 1);
            const body = new URLSearchParams({ action: 'set', food_id: foodId, qty });

            const res = await fetch(endpoint, { method: 'POST', body });
            const data = await res.json();
            if (data.success) window.location.reload();
        });
    });

    // Remove item from Cart
    document.querySelectorAll('.btn-remove-cart').forEach(btn => {
        btn.addEventListener('click', async () => {
            const foodId = btn.dataset.foodId;
            const body = new URLSearchParams({ action: 'remove', food_id: foodId });

            const res = await fetch(endpoint, { method: 'POST', body });
            const data = await res.json();
            if (data.success) window.location.reload();
        });
    });
});

window.addEventListener('scroll', () => {
    const btn = document.getElementById('scrollTopBtn');
    if (btn) btn.style.display = window.scrollY > 120 ? 'block' : 'none';
});

