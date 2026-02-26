<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $error = 'Introduce usuario y contraseña';
    } elseif (loginAdmin($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-page { display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; align-items: center; padding: 24px; }
        .admin-login { width: 100%; max-width: 400px; padding: 40px; background: var(--card); border-radius: var(--radius-xl); box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid var(--border); flex-shrink: 0; }
        .admin-login h1 { margin-bottom: 24px; font-size: 24px; }
        .admin-login .form-group { margin-bottom: 20px; }
        .admin-login label { display: block; margin-bottom: 8px; font-weight: 600; }
        .admin-login input { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: var(--radius-md); font-size: 16px; }
        .admin-login .error { color: var(--error); margin-bottom: 16px; font-size: 14px; }
        .login-credenciales { width: 100%; max-width: 280px; padding: 24px; background: var(--card-surface); border-radius: var(--radius-lg); border: 1px solid var(--border); flex-shrink: 0; }
        .login-credenciales h3 { font-size: 14px; color: var(--foreground-muted); margin-bottom: 16px; }
        .login-credenciales .credencial { margin-bottom: 12px; }
        .login-credenciales .credencial-label { font-size: 12px; color: var(--foreground-muted); }
        .login-credenciales .credencial-valor { font-size: 16px; font-weight: 600; font-family: monospace; }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="admin-login">
            <h1>Panel de administración</h1>
            <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;">Entrar</button>
            </form>
            <p style="margin-top: 24px; font-size: 12px; color: var(--foreground-muted);">
                <a href="../index.php">← Volver a la tienda</a>
            </p>
        </div>
        <div class="login-credenciales">
            <h3>Credenciales por defecto</h3>
            <div class="credencial">
                <div class="credencial-label">Usuario</div>
                <div class="credencial-valor">admin</div>
            </div>
            <div class="credencial">
                <div class="credencial-label">Contraseña</div>
                <div class="credencial-valor">admin123</div>
            </div>
        </div>
    </div>
</body>
</html>
