<?php
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = $id ? obtenerProducto($id) : null;

if (!$producto) {
    header('Location: productos.php');
    exit;
}

$numItems = obtenerNumeroItems();
$descripcion = $producto['descripcion'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOMMERCE - <?= htmlspecialchars($producto['nombre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="header-logo">
                <a href="index.php">ECOMMERCE</a>
            </div>
            <nav class="header-nav">
                <a href="index.php" class="nav-link">Inicio</a>
                <a href="productos.php" class="nav-link active">Productos</a>
                <a href="carrito.php" class="nav-link">Carrito</a>
                <a href="admin/" class="nav-link nav-admin">Admin</a>
                <div class="header-cart">
                    <a href="carrito.php" id="cart-link" class="cart-link" aria-label="Ver carrito">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <?php if ($numItems > 0): ?>
                        <span class="cart-badge"><?= $numItems ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <nav class="breadcrumb">
                <a href="index.php">Inicio</a>
                <span class="breadcrumb-sep">/</span>
                <a href="productos.php">Productos</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current"><?= htmlspecialchars($producto['nombre']) ?></span>
            </nav>

            <section class="product-detail">
                <div class="product-detail-image">
                    <?php if ($producto['imagen']): ?>
                    <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                    <?php else: ?>
                    <div class="product-detail-placeholder"></div>
                    <?php endif; ?>
                    <span class="product-badge">Nuevo</span>
                </div>
                <div class="product-detail-info">
                    <h1 class="product-detail-name"><?= htmlspecialchars($producto['nombre']) ?></h1>
                    <p class="product-detail-price"><?= number_format($producto['precio'], 2, ',', '') ?> €</p>
                    <?php if ($descripcion): ?>
                    <div class="product-detail-description">
                        <h3>Descripción</h3>
                        <p><?= nl2br(htmlspecialchars($descripcion)) ?></p>
                    </div>
                    <?php endif; ?>
                    <form method="post" action="" class="product-detail-form">
                        <input type="hidden" name="accion" value="añadir">
                        <input type="hidden" name="id_producto" value="<?= $producto['id'] ?>">
                        <div class="product-detail-quantity">
                            <label for="cantidad">Cantidad</label>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn quantity-btn-minus" aria-label="Reducir">−</button>
                                <input type="number" name="cantidad" id="cantidad" value="1" min="1" max="99">
                                <button type="button" class="quantity-btn quantity-btn-plus" aria-label="Aumentar">+</button>
                            </div>
                        </div>
                        <button type="submit" class="btn-add-cart btn-add-cart-large">Añadir al carrito</button>
                    </form>
                    <a href="productos.php" class="link-back">← Volver al catálogo</a>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div>
                <div class="footer-logo">ECOMMERCE</div>
                <p class="footer-tagline">Tu tienda online de confianza</p>
            </div>
            <div>
                <h4 class="footer-title">Enlaces</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="carrito.php">Carrito</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Legal</h4>
                <ul class="footer-links">
                    <li><a href="#">Política de privacidad</a></li>
                    <li><a href="#">Términos y condiciones</a></li>
                </ul>
            </div>
        </div>
        <p class="footer-copyright">© <?= date('Y') ?> ECOMMERCE. Todos los derechos reservados.</p>
    </footer>
    <script src="js/cart-animation.js"></script>
    <script>
        document.querySelector('.quantity-btn-minus')?.addEventListener('click', function() {
            const input = document.getElementById('cantidad');
            const val = Math.max(1, parseInt(input.value) - 1);
            input.value = val;
        });
        document.querySelector('.quantity-btn-plus')?.addEventListener('click', function() {
            const input = document.getElementById('cantidad');
            const val = Math.min(99, parseInt(input.value) + 1);
            input.value = val;
        });
    </script>
</body>
</html>
