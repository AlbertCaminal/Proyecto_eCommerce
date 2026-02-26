<?php
/**
 * Crea el usuario admin si no existe. Ejecuta una sola vez.
 * Credenciales: admin / admin123
 */
require_once __DIR__ . '/../includes/database.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$db = getDb();
$stmt = $db->prepare("INSERT INTO usuarios (username, password_hash, email, rol) VALUES ('admin', ?, 'admin@ecommerce.local', 'admin') ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
$stmt->execute([$hash]);
echo "Usuario admin creado/actualizado. Credenciales: admin / admin123\n";
