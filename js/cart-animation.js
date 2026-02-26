/**
 * Animación de producto volando hacia el carrito al añadir
 * Soporta clics rápidos: cada clic lanza una animación independiente
 */
document.addEventListener('DOMContentLoaded', function() {
    const cartLink = document.getElementById('cart-link');
    const addForms = document.querySelectorAll('.product-card form, .product-detail-form');
    
    function updateBadge(count) {
        let badge = cartLink?.querySelector('.cart-badge');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'cart-badge';
                cartLink?.appendChild(badge);
            }
            badge.textContent = count;
            badge.classList.add('cart-badge-bump');
            setTimeout(() => badge.classList.remove('cart-badge-bump'), 300);
        } else if (badge) {
            badge.remove();
        }
    }
    
    addForms.forEach(form => {
        const accionInput = form.querySelector('input[name="accion"][value="añadir"]');
        if (!accionInput) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const cartRect = cartLink?.getBoundingClientRect();
            if (!cartLink || !document.body.contains(cartLink) || !cartRect?.width) {
                form.submit();
                return;
            }
            
            const button = form.querySelector('.btn-add-cart');
            const productCard = form.closest('.product-card');
            const productDetail = form.closest('.product-detail');
            const productImage = productCard?.querySelector('.product-image img')
                || productDetail?.querySelector('.product-detail-image img');
            const formData = new FormData(form);
            
            const btnRect = button?.getBoundingClientRect();
            if (!btnRect || !cartRect) {
                form.submit();
                return;
            }
            
            const flyer = document.createElement('div');
            flyer.className = 'cart-flyer';
            
            if (productImage && productImage.src) {
                const img = document.createElement('img');
                img.src = productImage.src;
                img.alt = '';
                flyer.appendChild(img);
            } else {
                flyer.classList.add('cart-flyer-placeholder');
            }
            
            document.body.appendChild(flyer);
            
            const rand = () => (Math.random() - 0.5) * 16;
            const startX = btnRect.left + btnRect.width / 2 + rand();
            const startY = btnRect.top + btnRect.height / 2 + rand();
            const endX = cartRect.left + cartRect.width / 2;
            const endY = cartRect.top + cartRect.height / 2;
            
            flyer.style.setProperty('--start-x', startX + 'px');
            flyer.style.setProperty('--start-y', startY + 'px');
            flyer.style.setProperty('--end-x', endX + 'px');
            flyer.style.setProperty('--end-y', endY + 'px');
            
            flyer.classList.add('cart-flyer-active');
            
            fetch('api/add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) updateBadge(data.count);
            })
            .catch(() => form.submit());
            
            flyer.addEventListener('animationend', function() {
                flyer.remove();
            }, { once: true });
        });
    });
});
