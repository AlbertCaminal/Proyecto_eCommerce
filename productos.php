<?php
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

$productos = obtenerProductos();
$numItems = obtenerNumeroItems();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOMMERCE - Nuestros Productos</title>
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
            <section class="section-header" id="productos">
                <h1 class="section-title">Nuestros Productos</h1>
                <p class="section-subtitle">Descubre nuestra amplia selección de productos</p>
            </section>

            <section class="products-section">
                <div class="products-grid">
                    <?php foreach ($productos as $producto): ?>
                    <article class="product-card">
                        <a href="producto.php?id=<?= $producto['id'] ?>" class="product-image-link">
                            <div class="product-image">
                                <?php if ($producto['imagen']): ?>
                                <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                                <?php else: ?>
                                <div class="product-image-placeholder"></div>
                                <?php endif; ?>
                                <span class="product-badge">Nuevo</span>
                            </div>
                        </a>
                        <div class="product-content">
                            <h3 class="product-name"><a href="producto.php?id=<?= $producto['id'] ?>"><?= htmlspecialchars($producto['nombre']) ?></a></h3>
                            <p class="product-price"><?= number_format($producto['precio'], 2, ',', '') ?> €</p>
                            <form method="post" action="">
                                <input type="hidden" name="accion" value="añadir">
                                <input type="hidden" name="id_producto" value="<?= $producto['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <button type="submit" class="btn-add-cart">Añadir al carrito</button>
                            </form>
                        </div>
                    </article>
                    <?php endforeach; ?>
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
</body>
</html>
