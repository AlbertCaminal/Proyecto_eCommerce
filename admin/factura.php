<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/database.php';

$id = (int)($_GET['id'] ?? 0);
$formato = $_GET['formato'] ?? 'html';

if ($id < 1) {
    header('Location: pedidos.php');
    exit;
}

$db = getDb();
$stmt = $db->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    header('Location: pedidos.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM pedido_items WHERE pedido_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

if ($formato === 'pdf' && file_exists(__DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php')) {
    require_once __DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php';
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8');
    $pdf->SetCreator('eCommerce');
    $pdf->SetTitle('Factura #' . $pedido['id']);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 10);

    $html = '<h1>Factura #' . $pedido['id'] . '</h1>';
    $html .= '<p>Fecha: ' . date('d/m/Y H:i', strtotime($pedido['created_at'])) . '</p>';
    $html .= '<p>Email: ' . htmlspecialchars($pedido['email'] ?? '-') . '</p>';
    $html .= '<table border="1" cellpadding="5"><tr><th>Producto</th><th>Precio</th><th>Qty</th><th>Subtotal</th></tr>';
    foreach ($items as $i) {
        $html .= '<tr><td>' . htmlspecialchars($i['nombre']) . '</td><td>' . number_format($i['precio'], 2, ',', '') . ' €</td><td>' . $i['cantidad'] . '</td><td>' . number_format($i['subtotal'], 2, ',', '') . ' €</td></tr>';
    }
    $html .= '</table>';
    $html .= '<p><strong>Subtotal:</strong> ' . number_format($pedido['subtotal'], 2, ',', '') . ' €</p>';
    $html .= '<p><strong>IVA (21%):</strong> ' . number_format($pedido['iva'], 2, ',', '') . ' €</p>';
    $html .= '<p><strong>Total:</strong> ' . number_format($pedido['total'], 2, ',', '') . ' €</p>';

    $pdf->writeHTML($html);

    $pdf->Output('factura_' . $pedido['id'] . '.pdf', 'D');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #<?= $pedido['id'] ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .factura { max-width: 800px; margin: 40px auto; padding: 40px; background: white; }
        .factura h1 { margin-bottom: 24px; }
        .factura table { width: 100%; border-collapse: collapse; margin: 24px 0; }
        .factura th, .factura td { padding: 12px; border-bottom: 1px solid var(--border); text-align: left; }
        .factura .total { font-size: 20px; font-weight: 700; margin-top: 24px; }
        .factura-actions { margin-top: 32px; }
    </style>
</head>
<body>
    <div class="factura">
        <h1>Factura #<?= $pedido['id'] ?></h1>
        <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($pedido['email'] ?? '-') ?></p>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                <tr>
                    <td><?= htmlspecialchars($i['nombre']) ?></td>
                    <td><?= number_format($i['precio'], 2, ',', '') ?> €</td>
                    <td><?= $i['cantidad'] ?></td>
                    <td><?= number_format($i['subtotal'], 2, ',', '') ?> €</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>Subtotal (sin IVA): <?= number_format($pedido['subtotal'], 2, ',', '') ?> €</p>
        <p>IVA (21%): <?= number_format($pedido['iva'], 2, ',', '') ?> €</p>
        <p class="total">Total: <?= number_format($pedido['total'], 2, ',', '') ?> €</p>

        <div class="factura-actions">
            <?php if (file_exists(__DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php')): ?>
            <a href="factura.php?id=<?= $pedido['id'] ?>&formato=pdf" class="btn-primary">Descargar PDF</a>
            <?php endif; ?>
            <a href="pedidos.php" class="btn-secondary" style="margin-left: 16px;">Volver a pedidos</a>
        </div>
    </div>
</body>
</html>
