<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/database.php';

$db = getDb();
$stmt = $db->query("SELECT id, username, email, rol, created_at FROM usuarios ORDER BY id");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Usuarios</title>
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
            <a href="pedidos.php">Pedidos</a>
            <a href="informes.php">Informes</a>
            <a href="usuarios.php"><strong>Usuarios</strong></a>
            <a href="logout.php" style="margin-left: auto;">Salir</a>
        </nav>
    </header>

    <main class="admin-container">
        <h1 style="margin-bottom: 24px;">Gestión de usuarios</h1>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha de registro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($u['rol']) ?></td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
