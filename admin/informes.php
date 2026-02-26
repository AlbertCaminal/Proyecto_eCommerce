<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/../includes/database.php';

$db = getDb();

// Resumen por mes
$stmt = $db->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as mes,
        COUNT(*) as num_pedidos,
        SUM(total) as total_ventas
    FROM pedidos
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY mes DESC
    LIMIT 12
");
$perMes = $stmt->fetchAll();

// Total general
$stmt = $db->query("SELECT COUNT(*) as n, SUM(total) as t FROM pedidos");
$total = $stmt->fetch();

// Predicción de ventas: media de los últimos meses o estimación aleatoria si no hay datos
$prediccionVentas = 0;
$prediccionPedidos = 0;
$tendencia = null;
$prediccionSimulada = false;

if (count($perMes) >= 2) {
    $ultimosMeses = array_slice($perMes, 0, 6);
    $sumaVentas = array_sum(array_column($ultimosMeses, 'total_ventas'));
    $sumaPedidos = array_sum(array_column($ultimosMeses, 'num_pedidos'));
    $prediccionVentas = $sumaVentas / count($ultimosMeses);
    $prediccionPedidos = round($sumaPedidos / count($ultimosMeses));
    if ($perMes[0]['total_ventas'] > $perMes[1]['total_ventas']) {
        $tendencia = 'subida';
    } elseif ($perMes[0]['total_ventas'] < $perMes[1]['total_ventas']) {
        $tendencia = 'bajada';
    }
} else {
    // Predicciones simuladas cuando no hay suficientes datos (basadas en fecha para consistencia)
    $seed = (int) date('Ymd');
    mt_srand($seed);
    $prediccionVentas = round(mt_rand(800, 4500) + mt_rand(0, 99) / 100, 2);
    $prediccionPedidos = mt_rand(8, 45);
    $tendencia = mt_rand(0, 1) ? 'subida' : 'bajada';
    $prediccionSimulada = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Informes</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        html, body { min-height: 100%; overflow-y: auto; }
        .admin-header { background: var(--foreground); color: white; padding: 20px 0; margin-bottom: 32px; }
        .admin-nav { display: flex; gap: 24px; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .admin-nav a { color: white; text-decoration: none; }
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .informe-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 32px; }
        .informe-stat { background: var(--card); padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); }
        .prediccion-section { background: linear-gradient(135deg, var(--primary) 0%, #4F46E5 100%); color: white; padding: 24px; border-radius: var(--radius-lg); margin-bottom: 32px; }
        .prediccion-section h3 { margin-bottom: 16px; font-size: 18px; opacity: 0.95; }
        .prediccion-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
        .prediccion-item { background: rgba(255,255,255,0.15); padding: 16px; border-radius: var(--radius-md); }
        .prediccion-item .label { font-size: 12px; opacity: 0.9; margin-bottom: 4px; }
        .prediccion-item .value { font-size: 24px; font-weight: 800; }
        .tendencia { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; font-size: 14px; }
        .tendencia.subida { color: #86EFAC; }
        .tendencia.bajada { color: #FCA5A5; }
        .chart-container { max-width: 600px; margin: 32px 0; background: var(--card); padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); }
        .chart-container .chart-wrapper { position: relative; height: 280px; width: 100%; min-height: 200px; }
        .informe-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        .admin-container { padding-bottom: 60px; }
        .informe-table th, .informe-table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--border); }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="pedidos.php">Pedidos</a>
            <a href="informes.php"><strong>Informes</strong></a>
            <a href="usuarios.php">Usuarios</a>
            <a href="logout.php" style="margin-left: auto;">Salir</a>
        </nav>
    </header>

    <main class="admin-container">
        <h1 style="margin-bottom: 24px;">Informes de ventas</h1>

        <div class="informe-stats">
            <div class="informe-stat">
                <h3 style="color: var(--foreground-muted); margin-bottom: 8px;">Total pedidos</h3>
                <div style="font-size: 32px; font-weight: 800;"><?= (int)$total['n'] ?></div>
            </div>
            <div class="informe-stat">
                <h3 style="color: var(--foreground-muted); margin-bottom: 8px;">Ingresos totales</h3>
                <div style="font-size: 32px; font-weight: 800; color: var(--primary);"><?= number_format($total['t'] ?? 0, 2, ',', '') ?> €</div>
            </div>
        </div>

        <div class="prediccion-section">
            <h3>📈 Predicción de ventas</h3>
            <p style="margin-bottom: 20px; opacity: 0.9; font-size: 14px;">
                <?php if ($prediccionSimulada): ?>
                Estimación simulada (sin datos suficientes). Los valores se actualizan diariamente.
                <?php else: ?>
                Estimación basada en la media de los últimos <?= min(6, count($perMes)) ?> meses.
                <?php endif; ?>
            </p>
            <div class="prediccion-grid">
                <div class="prediccion-item">
                    <div class="label">Ventas estimadas próximo mes</div>
                    <div class="value"><?= number_format($prediccionVentas, 2, ',', '') ?> €</div>
                </div>
                <div class="prediccion-item">
                    <div class="label">Pedidos estimados próximo mes</div>
                    <div class="value"><?= (int)$prediccionPedidos ?></div>
                </div>
                <div class="prediccion-item">
                    <div class="label">Tendencia estimada</div>
                    <div class="value"><?= $tendencia === 'subida' ? '↗ Subiendo' : '↘ Bajando' ?></div>
                    <div class="tendencia <?= $tendencia ?>">
                        <?= $tendencia === 'subida' ? 'Expectativa positiva para el próximo mes' : 'Expectativa de ajuste para el próximo mes' ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="chart-container">
            <h3>Ventas por mes y predicción</h3>
            <div class="chart-wrapper">
                <canvas id="chartVentes"></canvas>
            </div>
        </div>

        <?php
        $labelsChart = [];
        $datosRealesChart = [];
        $prediccionMes = null;
        if (!empty($perMes)) {
            $labelsChart = array_map(fn($r) => $r['mes'], $perMes);
            $datosRealesChart = array_map(fn($r) => (float)$r['total_ventas'], $perMes);
            if ($prediccionVentas > 0) {
                $prox = explode('-', $perMes[0]['mes']);
                $anio = (int)$prox[0];
                $mes = (int)$prox[1] + 1;
                if ($mes > 12) { $mes = 1; $anio++; }
                $prediccionMes = $anio . '-' . str_pad($mes, 2, '0', STR_PAD_LEFT);
            }
        } else {
            $seed = (int) date('Ymd');
            mt_srand($seed);
            for ($i = 5; $i >= 0; $i--) {
                $f = date('Y-m', strtotime("-$i months"));
                $labelsChart[] = $f;
                $datosRealesChart[] = round(mt_rand(300, 1200) + mt_rand(0, 99) / 100, 2);
            }
            $prox = date('Y-m', strtotime('+1 month'));
            $prediccionMes = $prox;
        }
        ?>

        <?php if (!empty($perMes)): ?>
        <table class="informe-table">
            <thead>
                <tr>
                    <th>Mes</th>
                    <th>Pedidos</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perMes as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['mes']) ?></td>
                    <td><?= $r['num_pedidos'] ?></td>
                    <td><?= number_format($r['total_ventas'], 2, ',', '') ?> €</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color: var(--foreground-muted); margin-top: 24px;">No hay ventas registradas. El gráfico muestra datos simulados.</p>
        <?php endif; ?>

        <script>
            const ctx = document.getElementById('chartVentes');
            if (ctx && typeof Chart !== 'undefined') {
                const labels = <?= json_encode($labelsChart) ?>;
                const datosReales = <?= json_encode($datosRealesChart) ?>;
                const prediccion = <?= json_encode($prediccionVentas) ?>;
                const prediccionMesLabel = <?= json_encode($prediccionMes) ?>;
                const labelsConPred = prediccionMesLabel ? [...labels, prediccionMesLabel] : labels;
                const datosRealesPadded = prediccionMesLabel ? [...datosReales, null] : datosReales;
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labelsConPred,
                        datasets: [
                            {
                                label: '<?= !empty($perMes) ? "Ventas reales (€)" : "Ventas simuladas (€)" ?>',
                                data: datosRealesPadded,
                                backgroundColor: 'rgba(99, 102, 241, 0.5)',
                                borderColor: 'rgb(99, 102, 241)',
                                borderWidth: 1
                            },
                            ...(prediccion > 0 ? [{
                                label: 'Predicción próximo mes (€)',
                                data: [...Array(datosReales.length).fill(null), prediccion],
                                backgroundColor: 'rgba(16, 185, 129, 0.6)',
                                borderColor: 'rgb(16, 185, 129)',
                                borderWidth: 1
                            }] : [])
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }
        </script>
    </main>
</body>
</html>
