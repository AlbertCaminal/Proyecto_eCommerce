<?php
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

// Respuesta AJAX para actualizar/eliminar del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && 
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
    $accion = $_POST['accion'] ?? '';
    $idProducto = isset($_POST['id_producto']) ? (int)$_POST['id_producto'] : 0;
    
    if ($idProducto >= 1) {
        if ($accion === 'actualizar' && isset($_POST['cantidad'])) {
            $cantidad = (int)$_POST['cantidad'];
            if ($cantidad < 1) {
                eliminarDelCarrito($idProducto);
            } else {
                actualizarCantidad($idProducto, $cantidad);
            }
        } elseif ($accion === 'eliminar') {
            eliminarDelCarrito($idProducto);
        }
    }
    
    $carrito = obtenerCarrito();
    $subtotal = calcularSubtotal();
    $iva = calcularIVA($subtotal);
    $total = calcularTotal();
    
    $itemSubtotal = 0;
    $itemCantidad = 0;
    foreach ($carrito as $item) {
        if ((int)$item['id'] === $idProducto) {
            $itemSubtotal = $item['subtotal'];
            $itemCantidad = $item['cantidad'];
            break;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'subtotal' => round($subtotal, 2),
        'iva' => round($iva, 2),
        'total' => round($total, 2),
        'item_subtotal' => round($itemSubtotal, 2),
        'item_cantidad' => $itemCantidad,
        'num_items' => obtenerNumeroItems(),
        'item_removed' => ($itemCantidad === 0)
    ]);
    exit;
}

$carrito = obtenerCarrito();
$subtotal = calcularSubtotal();
$iva = calcularIVA($subtotal);
$total = calcularTotal();
$numItems = obtenerNumeroItems();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOMMERCE - Carrito de la compra</title>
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
                <a href="productos.php" class="nav-link">Productos</a>
                <a href="carrito.php" class="nav-link active">Carrito</a>
                <a href="admin/" class="nav-link nav-admin">Admin</a>
                <div class="header-cart" id="header-cart-container">
                    <a href="carrito.php" class="cart-link" aria-label="Ver carrito">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <?php if ($numItems > 0): ?>
                        <span class="cart-badge" id="header-cart-badge"><?= $numItems ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <section class="cart-section">
                <h1 class="section-title">Carrito de la compra</h1>

                <?php if (empty($carrito)): ?>
                <div class="cart-empty">
                    <div class="cart-empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </div>
                    <h2 class="cart-empty-title">Tu carrito está vacío</h2>
                    <p class="cart-empty-text">Añade productos desde nuestra tienda para empezar a comprar.</p>
                    <a href="index.php" class="btn-secondary">Seguir comprando</a>
                </div>
                <?php else: ?>
                <div class="cart-content">
                    <div class="cart-items">
                        <?php foreach ($carrito as $item): ?>
                        <div class="cart-item" data-product-id="<?= $item['id'] ?>">
                            <div class="cart-item-image">
                                <?php if (!empty($item['imagen'])): ?>
                                <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['nombre']) ?>">
                                <?php else: ?>
                                <div class="product-image-placeholder"></div>
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-details">
                                <h3 class="cart-item-name"><?= htmlspecialchars($item['nombre']) ?></h3>
                                <p class="cart-item-price"><?= number_format($item['precio'], 2, ',', '') ?> € / ud</p>
                            </div>
                            <div class="cart-item-quantity">
                                <div class="quantity-form-wrapper">
                                    <form method="post" class="cart-quantity-form" data-action="decrease">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id_producto" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="cantidad" value="<?= max(0, $item['cantidad'] - 1) ?>">
                                        <button type="submit" class="quantity-btn" <?= $item['cantidad'] <= 1 ? 'disabled' : '' ?>>−</button>
                                    </form>
                                    <span class="quantity-value"><?= $item['cantidad'] ?></span>
                                    <form method="post" class="cart-quantity-form" data-action="increase">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="id_producto" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="cantidad" value="<?= $item['cantidad'] + 1 ?>">
                                        <button type="submit" class="quantity-btn">+</button>
                                    </form>
                                </div>
                            </div>
                            <div class="cart-item-subtotal">
                                <p class="subtotal-label">Subtotal</p>
                                <p class="subtotal-value" data-subtotal="<?= $item['subtotal'] ?>"><?= number_format($item['subtotal'], 2, ',', '') ?> €</p>
                            </div>
                            <div class="cart-item-actions">
                                <form method="post" class="cart-item-delete-form" data-product-id="<?= $item['id'] ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_producto" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn-delete" title="Eliminar" aria-label="Eliminar producto">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <aside class="cart-summary">
                        <h3 class="footer-title" style="margin-bottom: var(--spacing-lg);">Resumen del pedido</h3>
                        <div class="summary-row">
                            <span class="summary-label">Subtotal (sin IVA)</span>
                            <span class="summary-value" id="cart-summary-subtotal"><?= number_format($subtotal, 2, ',', '') ?> €</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">IVA (21%)</span>
                            <span class="summary-value" id="cart-summary-iva"><?= number_format($iva, 2, ',', '') ?> €</span>
                        </div>
                        <div class="summary-row total">
                            <span class="summary-label">Total</span>
                            <span class="summary-value" id="cart-summary-total"><?= number_format($total, 2, ',', '') ?> €</span>
                        </div>
                        <a href="checkout.php" class="btn-primary">Finalizar compra / Pagar con Stripe</a>
                        <a href="index.php" class="btn-secondary">Seguir comprando</a>
                    </aside>
                </div>
                <?php endif; ?>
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
    <?php if (!empty($carrito)): ?>
    <script src="js/cart-update.js"></script>
    <?php endif; ?>
</body>
</html>
