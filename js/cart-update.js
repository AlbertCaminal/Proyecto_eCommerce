/**
 * Actualización del carrito vía AJAX sin recargar la página
 */
document.addEventListener('DOMContentLoaded', function() {
    const formatPrice = (num) => num.toFixed(2).replace('.', ',') + ' €';

    function updateBadge(count) {
        const container = document.getElementById('header-cart-container');
        let badge = document.getElementById('header-cart-badge');
        const cartLink = container?.querySelector('.cart-link');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'cart-badge';
                badge.id = 'header-cart-badge';
                cartLink?.appendChild(badge);
            }
            badge.textContent = count;
        } else if (badge) {
            badge.remove();
        }
    }

    function updateSummary(data) {
        const subtotalEl = document.getElementById('cart-summary-subtotal');
        const ivaEl = document.getElementById('cart-summary-iva');
        const totalEl = document.getElementById('cart-summary-total');
        if (subtotalEl) subtotalEl.textContent = formatPrice(data.subtotal);
        if (ivaEl) ivaEl.textContent = formatPrice(data.iva);
        if (totalEl) totalEl.textContent = formatPrice(data.total);
    }

    function setItemLoading(cartItem, loading) {
        const btns = cartItem.querySelectorAll('.quantity-btn, .btn-delete');
        btns.forEach(btn => {
            btn.disabled = loading;
        });
    }

    function handleCartUpdate(form, formData) {
        const cartItem = form.closest('.cart-item');
        const isDelete = formData.get('accion') === 'eliminar';
        if (cartItem) setItemLoading(cartItem, true);

        fetch('carrito.php', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData,
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                location.reload();
                return;
            }

            updateSummary(data);
            updateBadge(data.num_items);

            if (data.item_removed) {
                cartItem?.remove();
                if (document.querySelectorAll('.cart-item').length === 0) {
                    location.reload();
                }
            } else {
                const quantitySpan = cartItem?.querySelector('.quantity-value');
                const subtotalEl = cartItem?.querySelector('.subtotal-value');
                const minusForm = cartItem?.querySelector('[data-action="decrease"]');
                const plusForm = cartItem?.querySelector('[data-action="increase"]');
                const minusBtn = minusForm?.querySelector('.quantity-btn');

                if (quantitySpan) quantitySpan.textContent = data.item_cantidad;
                if (subtotalEl) {
                    subtotalEl.textContent = formatPrice(data.item_subtotal);
                    subtotalEl.dataset.subtotal = data.item_subtotal;
                }

                if (minusForm) {
                    const cantInput = minusForm.querySelector('input[name="cantidad"]');
                    if (cantInput) cantInput.value = Math.max(0, data.item_cantidad - 1);
                }
                if (plusForm) {
                    const cantInput = plusForm.querySelector('input[name="cantidad"]');
                    if (cantInput) cantInput.value = data.item_cantidad + 1;
                }
                if (minusBtn) {
                    minusBtn.disabled = data.item_cantidad <= 1;
                }
                setItemLoading(cartItem, false);
            }
        })
        .catch(() => location.reload());
    }

    document.querySelectorAll('.cart-quantity-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const cartItem = this.closest('.cart-item');
            const quantitySpan = cartItem?.querySelector('.quantity-value');
            const currentQty = parseInt(quantitySpan?.textContent || '1', 10);
            const isIncrease = this.dataset.action === 'increase';
            const newQty = isIncrease ? currentQty + 1 : Math.max(0, currentQty - 1);

            const formData = new FormData();
            formData.append('accion', 'actualizar');
            formData.append('id_producto', this.querySelector('input[name="id_producto"]').value);
            formData.append('cantidad', String(newQty));

            handleCartUpdate(this, formData);
        });
    });

    document.querySelectorAll('.cart-item-delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleCartUpdate(this, new FormData(this));
        });
    });
});
