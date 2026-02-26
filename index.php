<?php
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

$productos = obtenerProductos();
$destacados = array_slice($productos, 0, 4);
$numItems = obtenerNumeroItems();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOMMERCE - Tu tienda online de confianza</title>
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
                <a href="index.php" class="nav-link active">Inicio</a>
                <a href="productos.php" class="nav-link">Productos</a>
                <a href="carrito.php" class="nav-link">Carrito</a>
                <a href="admin/" class="nav-link nav-admin">Admin</a>
                <div class="header-cart">
                    <a href="carrito.php" class="cart-link" aria-label="Ver carrito">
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

    <!-- Hero -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Descubre productos increíbles</h1>
                <p class="hero-subtitle">Calidad, variedad y los mejores precios. Todo lo que necesitas en un solo lugar.</p>
                <a href="productos.php" class="btn-hero">Ver todos los productos</a>
            </div>
        </div>
    </section>

    <!-- Productos destacados -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Productos destacados</h2>
                <p class="section-subtitle">Los favoritos de nuestros clientes</p>
            </div>
            <div class="featured-grid">
                <?php foreach ($destacados as $producto): ?>
                <article class="featured-card">
                    <a href="producto.php?id=<?= $producto['id'] ?>" class="featured-card-link">
                        <div class="featured-image">
                            <?php if ($producto['imagen']): ?>
                            <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                            <?php else: ?>
                            <div class="featured-image-placeholder"></div>
                            <?php endif; ?>
                            <span class="featured-badge">Destacado</span>
                        </div>
                        <div class="featured-content">
                            <h3 class="featured-name"><?= htmlspecialchars($producto['nombre']) ?></h3>
                            <p class="featured-price"><?= number_format($producto['precio'], 2, ',', '') ?> €</p>
                            <span class="featured-cta">Ver producto →</span>
                        </div>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="featured-actions">
                <a href="productos.php" class="btn-primary">Ver catálogo completo</a>
            </div>
        </div>
    </section>

    <!-- Beneficios -->
    <section class="benefits-section">
        <div class="container">
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">✓</div>
                    <h3 class="benefit-title">Envío rápido</h3>
                    <p class="benefit-text">Recibe tu pedido en 24-48 horas en toda España.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">✓</div>
                    <h3 class="benefit-title">Pago seguro</h3>
                    <p class="benefit-text">Tu información está protegida con encriptación SSL.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">✓</div>
                    <h3 class="benefit-title">Devoluciones fáciles</h3>
                    <p class="benefit-text">30 días para devolver tu compra sin preguntas.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">✓</div>
                    <h3 class="benefit-title">Atención al cliente</h3>
                    <p class="benefit-text">Estamos aquí para ayudarte cuando lo necesites.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">¿Listo para empezar a comprar?</h2>
                <p class="cta-subtitle">Explora nuestro catálogo y encuentra todo lo que buscas.</p>
                <a href="productos.php" class="btn-cta">Ir a la tienda</a>
            </div>
        </div>
    </section>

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
                    <li><a href="admin/">Admin</a></li>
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
</body>
</html>
