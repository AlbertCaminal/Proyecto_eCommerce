<?php
/**
 * Funciones para gestionar el carrito de la compra
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/**
 * Añadir producto al carrito
 */
function añadirAlCarrito($idProducto, $cantidad = 1) {
    if (isset($_SESSION['carrito'][$idProducto])) {
        $_SESSION['carrito'][$idProducto] += $cantidad;
    } else {
        $_SESSION['carrito'][$idProducto] = $cantidad;
    }
}

/**
 * Actualizar cantidad de un producto en el carrito
 */
function actualizarCantidad($idProducto, $cantidad) {
    if ($cantidad > 0) {
        $_SESSION['carrito'][$idProducto] = $cantidad;
    } else {
        eliminarDelCarrito($idProducto);
    }
}

/**
 * Eliminar producto del carrito
 */
function eliminarDelCarrito($idProducto) {
    if (isset($_SESSION['carrito'][$idProducto])) {
        unset($_SESSION['carrito'][$idProducto]);
    }
}

/**
 * Obtener todos los productos del carrito con sus detalles
 */
function obtenerCarrito() {
    require_once __DIR__ . '/productos.php';
    $carrito = [];
    
    if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $idProducto => $cantidad) {
            $producto = obtenerProducto($idProducto);
            if ($producto && is_array($producto)) {
                $producto['cantidad'] = $cantidad;
                $producto['subtotal'] = $producto['precio'] * $cantidad;
                $carrito[] = $producto;
            }
        }
    }
    
    return $carrito;
}

/**
 * Calcular subtotal del carrito (sin IVA)
 */
function calcularSubtotal() {
    $carrito = obtenerCarrito();
    $subtotal = 0;
    
    foreach ($carrito as $item) {
        $subtotal += $item['subtotal'];
    }
    
    return $subtotal;
}

/**
 * Calcular IVA (21%)
 */
function calcularIVA($subtotal) {
    return $subtotal * 0.21;
}

/**
 * Calcular total con IVA
 */
function calcularTotal() {
    $subtotal = calcularSubtotal();
    $iva = calcularIVA($subtotal);
    return $subtotal + $iva;
}

/**
 * Obtener número de items en el carrito
 */
function obtenerNumeroItems() {
    $total = 0;
    if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $cantidad) {
            $total += (int)$cantidad;
        }
    }
    return $total;
}

// Procesar acciones del carrito (solo POST tradicional, no AJAX)
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if (!defined('CARRITO_API_REQUEST') && $_SERVER['REQUEST_METHOD'] === 'POST' && !$isAjax) {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'añadir':
                if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
                    añadirAlCarrito($_POST['id_producto'], (int)$_POST['cantidad']);
                }
                break;
                
            case 'actualizar':
                if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
                    actualizarCantidad($_POST['id_producto'], (int)$_POST['cantidad']);
                }
                break;
                
            case 'eliminar':
                if (isset($_POST['id_producto'])) {
                    eliminarDelCarrito($_POST['id_producto']);
                }
                break;
        }
        
        // Al añadir: permanecer en la tienda (index). Actualizar/eliminar: ir al carrito
        $redirect = ($_POST['accion'] === 'añadir') ? 'index.php' : 'carrito.php';
        header('Location: ' . $redirect);
        exit;
    }
}