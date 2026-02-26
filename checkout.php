<?php
/**
 * Checkout - Crea sesión Stripe y redirige al pago
 */
require_once __DIR__ . '/includes/carrito.php';
require_once __DIR__ . '/includes/productos.php';

$carrito = obtenerCarrito();

if (empty($carrito)) {
    header('Location: carrito.php');
    exit;
}

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die('Ejecuta <code>composer install</code> en la carpeta del proyecto para instalar Stripe.');
}

require_once __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/stripe.php';
$secretKey = $config['secret_key'] ?? '';

if (empty($secretKey) || strpos($secretKey, 'sk_test_') !== 0) {
    die('Configura las claves de Stripe en <code>config/stripe.php</code>. Obténlas en <a href="https://dashboard.stripe.com/test/apikeys">dashboard.stripe.com</a>');
}

\Stripe\Stripe::setApiKey($secretKey);

$lineItems = [];
$subtotal = 0;

foreach ($carrito as $item) {
    $precioConIva = $item['precio'] * 1.21;
    $amountCents = (int) round($precioConIva * 100);
    $subtotal += $amountCents * $item['cantidad'];

    $lineItems[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $item['nombre'],
                'description' => $item['cantidad'] . ' x ' . number_format($item['precio'], 2, ',', '') . ' €',
            ],
            'unit_amount' => $amountCents,
        ],
        'quantity' => $item['cantidad'],
    ];
}

$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') 
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') 
    . dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = rtrim($baseUrl, '/');

try {
    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => $lineItems,
        'mode' => 'payment',
        'success_url' => $baseUrl . '/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => $baseUrl . '/carrito.php',
    ]);

    header('Location: ' . $session->url);
    exit;
} catch (\Exception $e) {
    die('Error en el checkout: ' . htmlspecialchars($e->getMessage()));
}
