<?php
/**
 * Autenticación admin
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAdmin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function loginAdmin(string $username, string $password): bool {
    require_once __DIR__ . '/../../includes/database.php';
    $db = getDb();
    $stmt = $db->prepare("SELECT id, username, password_hash FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        return true;
    }
    return false;
}

function logoutAdmin(): void {
    unset($_SESSION['admin_id'], $_SESSION['admin_username']);
}
