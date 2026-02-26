<?php
/**
 * Catálogo de productos del e-commerce
 */

$PRODUCTOS = [
    1 => [
        'id' => 1,
        'nombre' => 'Producto Premium',
        'precio' => 49.99,
        'imagen' => null,
        'descripcion' => 'Nuestra opción más exclusiva. Diseñado con los mejores materiales y acabados de primera calidad. Ideal para quienes buscan lo mejor sin compromisos.',
    ],
    2 => [
        'id' => 2,
        'nombre' => 'Producto Estándar',
        'precio' => 29.99,
        'imagen' => null,
        'descripcion' => 'El equilibrio perfecto entre calidad y precio. Una opción versátil que satisface las necesidades de la mayoría de nuestros clientes.',
    ],
    3 => [
        'id' => 3,
        'nombre' => 'Producto Básico',
        'precio' => 19.99,
        'imagen' => null,
        'descripcion' => 'Esencial y funcional. Todo lo que necesitas para empezar, sin gastar de más. Calidad garantizada.',
    ],
    4 => [
        'id' => 4,
        'nombre' => 'Producto Deluxe',
        'precio' => 79.99,
        'imagen' => null,
        'descripcion' => 'Experiencia premium en cada detalle. Fabricado con componentes de gama alta para los más exigentes.',
    ],
    5 => [
        'id' => 5,
        'nombre' => 'Producto Express',
        'precio' => 39.99,
        'imagen' => null,
        'descripcion' => 'Rapidez y eficiencia. Diseñado para quienes no tienen tiempo que perder. Entrega rápida incluida.',
    ],
    6 => [
        'id' => 6,
        'nombre' => 'Producto Classic',
        'precio' => 24.99,
        'imagen' => null,
        'descripcion' => 'Un clásico que nunca pasa de moda. Diseño atemporal y durabilidad probada durante años.',
    ],
    7 => [
        'id' => 7,
        'nombre' => 'Producto Moderno',
        'precio' => 34.99,
        'imagen' => null,
        'descripcion' => 'Líneas contemporáneas y tecnología actual. Perfecto para espacios actuales y estilos de vida dinámicos.',
    ],
    8 => [
        'id' => 8,
        'nombre' => 'Producto Pro',
        'precio' => 59.99,
        'imagen' => null,
        'descripcion' => 'Para profesionales que exigen lo máximo. Rendimiento superior y fiabilidad en cada uso.',
    ],
];

/**
 * Obtener todos los productos
 */
function obtenerProductos() {
    global $PRODUCTOS;
    return $PRODUCTOS;
}

/**
 * Obtener un producto por ID
 */
function obtenerProducto($id) {
    global $PRODUCTOS;
    return $PRODUCTOS[$id] ?? null;
}
