<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/database.php';

$db = getDb();

// Resumen de ventas
$stmt = $db->query("SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ingresos FROM pedidos");
$stats = $stmt->fetch();

// Últimos pedidos
$stmt = $db->query("SELECT * FROM pedidos ORDER BY created_at DESC LIMIT 10");
$pedidos = $stmt->fetchAll();

// Predicción de ventas (media últimos meses o aleatoria si no hay datos)
$stmt = $db->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as mes, COUNT(*) as n, SUM(total) as t
    FROM pedidos GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY mes DESC LIMIT 6
");
$perMes = $stmt->fetchAll();
$prediccionVentas = 0;
$prediccionSimulada = false;
if (count($perMes) >= 2) {
    $prediccionVentas = array_sum(array_column($perMes, 't')) / count($perMes);
} else {
    $seed = (int) date('Ymd');
    mt_srand($seed);
    $prediccionVentas = round(mt_rand(800, 4500) + mt_rand(0, 99) / 100, 2);
    $prediccionSimulada = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-header { background: var(--foreground); color: white; padding: 20px 0; margin-bottom: 32px; }
        .admin-nav { display: flex; gap: 24px; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .admin-nav a { color: white; text-decoration: none; }
        .admin-nav a:hover { color: var(--primary); }
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .admin-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 32px; }
        .admin-stat { background: var(--card); padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); }
        .admin-stat h3 { font-size: 14px; color: var(--foreground-muted); margin-bottom: 8px; }
        .admin-stat .value { font-size: 28px; font-weight: 800; color: var(--primary); }
        .admin-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: var(--radius-lg); overflow: hidden; }
        .admin-table th, .admin-table td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border); }
        .admin-table th { background: var(--card-surface); font-weight: 700; }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <a href="index.php"><strong>Dashboard</strong></a>
            <a href="pedidos.php">Pedidos</a>
            <a href="informes.php">Informes</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="logout.php" style="margin-left: auto;">Salir</a>
        </nav>
    </header>

    <main class="admin-container">
        <h1 style="margin-bottom: 24px;">Dashboard</h1>

        <div class="admin-stats">
            <div class="admin-stat">
                <h3>Total pedidos</h3>
                <div class="value"><?= (int)$stats['total'] ?></div>
            </div>
            <div class="admin-stat">
                <h3>Ingresos totales</h3>
                <div class="value"><?= number_format($stats['ingresos'], 2, ',', '') ?> €</div>
            </div>
            <div class="admin-stat" style="border-left: 4px solid var(--accent);">
                <h3>Predicción próximo mes</h3>
                <div class="value"><?= number_format($prediccionVentas, 2, ',', '') ?> €</div>
                <p style="font-size: 12px; color: var(--foreground-muted); margin-top: 8px;">
                    <?= $prediccionSimulada ? 'Estimación simulada' : 'Media de los últimos ' . count($perMes) . ' meses' ?>
                </p>
                <a href="informes.php" style="font-size: 12px; color: var(--primary); margin-top: 4px; display: inline-block;">Ver informes →</a>
            </div>
        </div>

        <h2 style="margin-bottom: 16px;">Últimos pedidos</h2>
        <?php if (empty($pedidos)): ?>
        <p style="color: var(--foreground-muted);">Aún no hay pedidos.</p>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Email</th>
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
                    <td><?= number_format($p['total'], 2, ',', '') ?> €</td>
                    <td><?= htmlspecialchars($p['estado']) ?></td>
                    <td><a href="factura.php?id=<?= $p['id'] ?>">Factura</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <p style="margin-top: 24px;"><a href="pedidos.php">Ver todos los pedidos →</a></p>
    </main>
</body>
</html>
