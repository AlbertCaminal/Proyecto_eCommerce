<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/database.php';

$db = getDb();
$stmt = $db->query("SELECT * FROM pedidos ORDER BY created_at DESC");
$pedidos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pedidos</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-header { background: var(--foreground); color: white; padding: 20px 0; margin-bottom: 32px; }
        .admin-nav { display: flex; gap: 24px; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .admin-nav a { color: white; text-decoration: none; }
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .admin-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: var(--radius-lg); overflow: hidden; }
        .admin-table th, .admin-table td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border); }
        .admin-table th { background: var(--card-surface); font-weight: 700; }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="pedidos.php"><strong>Pedidos</strong></a>
            <a href="informes.php">Informes</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="logout.php" style="margin-left: auto;">Salir</a>
        </nav>
    </header>

    <main class="admin-container">
        <h1 style="margin-bottom: 24px;">Listado de pedidos</h1>

        <?php if (empty($pedidos)): ?>
        <p style="color: var(--foreground-muted);">No hay pedidos.</p>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Email</th>
                    <th>Subtotal</th>
                    <th>IVA</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td>#<?= $p['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                    <td><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                    <td><?= number_format($p['subtotal'], 2, ',', '') ?> €</td>
                    <td><?= number_format($p['iva'], 2, ',', '') ?> €</td>
                    <td><?= number_format($p['total'], 2, ',', '') ?> €</td>
                    <td><?= htmlspecialchars($p['estado']) ?></td>
                    <td><a href="factura.php?id=<?= $p['id'] ?>">Factura</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </main>
</body>
</html>
