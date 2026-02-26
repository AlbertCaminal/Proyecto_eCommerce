<?php
/**
 * Página de confirmación después del pago Stripe
 */
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

$sessionId = $_GET['session_id'] ?? '';

if (empty($sessionId)) {
    header('Location: index.php');
    exit;
}

$totalPagat = 0;
$detalls = '';
$carrito = obtenerCarrito();
$subtotal = calcularSubtotal();
$iva = calcularIVA($subtotal);
$total = calcularTotal();

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    $config = require __DIR__ . '/config/stripe.php';
    $secretKey = $config['secret_key'] ?? '';

    if (!empty($secretKey)) {
        try {
            \Stripe\Stripe::setApiKey($secretKey);
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
            $totalPagat = $session->amount_total / 100;
            $detalls = $session->customer_details->email ?? '';
        } catch (\Exception $e) {
            // Ignorar errors de recuperació
        }
    }
}

// Guardar pedido en la base de datos
if (!empty($carrito) && file_exists(__DIR__ . '/includes/database.php')) {
    try {
        require_once __DIR__ . '/includes/database.php';
        $db = getDb();
        $stmt = $db->prepare("INSERT INTO pedidos (stripe_session_id, email, subtotal, iva, total, estado) VALUES (?, ?, ?, ?, ?, 'pagado')");
        $stmt->execute([$sessionId, $detalls, $subtotal, $iva, $total]);
        $pedidoId = $db->lastInsertId();

        $itemStmt = $db->prepare("INSERT INTO pedido_items (pedido_id, producto_id, nombre, precio, cantidad, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($carrito as $item) {
            $itemStmt->execute([
                $pedidoId,
                $item['id'],
                $item['nombre'],
                $item['precio'],
                $item['cantidad'],
                $item['subtotal']
            ]);
        }
    } catch (\Exception $e) {
        // Si no hay BD, continuar sin guardar
    }
}

$_SESSION['carrito'] = [];

$numItems = obtenerNumeroItems();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOMMERCE - Compra realizada</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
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
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <section class="cart-section" style="text-align: center; padding: 80px 20px;">
                <div style="font-size: 64px; margin-bottom: 24px; color: var(--accent);">✓</div>
                <h1 class="section-title">Gracias por tu compra</h1>
                <p class="section-subtitle" style="margin-bottom: 32px;">
                    Tu pago se ha procesado correctamente.
                </p>
                <?php if ($totalPagat > 0): ?>
                <p style="font-size: 18px; color: var(--foreground-muted); margin-bottom: 8px;">
                    Total pagado: <strong><?= number_format($totalPagat, 2, ',', '') ?> €</strong>
                </p>
                <?php endif; ?>
                <?php if ($detalls): ?>
                <p style="font-size: 14px; color: var(--foreground-light); margin-bottom: 32px;">
                    Recibirás la confirmación en <?= htmlspecialchars($detalls) ?>
                </p>
                <?php endif; ?>
                <a href="productos.php" class="btn-primary">Seguir comprando</a>
                <a href="index.php" class="btn-secondary" style="margin-left: 16px;">Volver al inicio</a>
            </section>
        </div>
    </main>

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
        </div>
        <p class="footer-copyright">© <?= date('Y') ?> ECOMMERCE. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
