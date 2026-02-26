<?php
/**
 * API para actualizar o eliminar productos del carrito (AJAX)
 */
define('CARRITO_API_REQUEST', true);
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/carrito.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['accion'], $_POST['id_producto'])) {
    echo json_encode(['success' => false]);
    exit;
}

$accion = $_POST['accion'] ?? '';
$idProducto = isset($_POST['id_producto']) ? (int)$_POST['id_producto'] : 0;

if ($idProducto < 1) {
    echo json_encode(['success' => false]);
    exit;
}

if ($accion === 'actualizar') {
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
    if ($cantidad < 1) {
        eliminarDelCarrito($idProducto);
    } else {
        actualizarCantidad($idProducto, $cantidad);
    }
} elseif ($accion === 'eliminar') {
    eliminarDelCarrito($idProducto);
} else {
    echo json_encode(['success' => false]);
    exit;
}

$carrito = obtenerCarrito();
$subtotal = calcularSubtotal();
$iva = calcularIVA($subtotal);
$total = calcularTotal();

// Buscar el item actualizado (si sigue en el carrito)
$itemSubtotal = 0;
$itemCantidad = 0;
foreach ($carrito as $item) {
    if ((int)$item['id'] === (int)$idProducto) {
        $itemSubtotal = $item['subtotal'];
        $itemCantidad = $item['cantidad'];
        break;
    }
}
$itemRemoved = ($itemCantidad === 0);

echo json_encode([
    'success' => true,
    'subtotal' => round($subtotal, 2),
    'iva' => round($iva, 2),
    'total' => round($total, 2),
    'item_subtotal' => round($itemSubtotal, 2),
    'item_cantidad' => $itemCantidad,
    'num_items' => obtenerNumeroItems(),
    'item_removed' => $itemRemoved
]);
