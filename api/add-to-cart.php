<?php
/**
 * API para añadir productos al carrito (AJAX)
 */
define('CARRITO_API_REQUEST', true);
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/carrito.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['accion'], $_POST['id_producto']) || $_POST['accion'] !== 'añadir') {
    echo json_encode(['success' => false]);
    exit;
}

$cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
añadirAlCarrito($_POST['id_producto'], $cantidad);

echo json_encode([
    'success' => true,
    'count' => obtenerNumeroItems()
]);
