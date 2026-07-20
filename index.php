<?php
session_start();
require_once 'config/db.php';
require_once 'includes/funciones.php';
$base = '';

// Estadísticas generales
$totalMateriales = $pdo->query("SELECT COUNT(*) FROM materiales")->fetchColumn();
$valorInventario = $pdo->query("SELECT SUM(stock_actual * precio_unitario) FROM materiales")->fetchColumn();
$totalProveedores = $pdo->query("SELECT COUNT(*) FROM proveedores")->fetchColumn();

// Materiales con stock bajo (stock_actual <= stock_minimo)
$stockBajo = $pdo->query("
    SELECT m.*, c.nombre AS categoria
    FROM materiales m
    LEFT JOIN categorias c ON m.categoria_id = c.id
    WHERE m.stock_actual <= m.stock_minimo
    ORDER BY (m.stock_actual - m.stock_minimo) ASC
")->fetchAll();

// Últimos movimientos
$ultimosMovimientos = $pdo->query("
    SELECT mv.*, m.nombre AS material_nombre
    FROM movimientos mv
    JOIN materiales m ON mv.material_id = m.id
    ORDER BY mv.fecha DESC
    LIMIT 8
")->fetchAll();

require_once 'includes/header.php';
?>

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat p-3">
            <span class="text-muted">Materiales registrados</span>
            <h2><?= (int)$totalMateriales ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3">
            <span class="text-muted">Valor total del inventario</span>
            <h2><?= formatoMoneda($valorInventario) ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3">
            <span class="text-muted">Proveedores activos</span>
            <h2><?= (int)$totalProveedores ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-stat p-3">
            <h5>⚠️ Materiales con stock bajo</h5>
            <?php if (empty($stockBajo)): ?>
                <p class="text-muted mb-0">No hay materiales con stock bajo mínimo. Todo en orden.</p>
            <?php else: ?>
                <table class="table table-sm mt-2">
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Categoría</th>
                            <th>Stock actual</th>
                            <th>Stock mínimo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stockBajo as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nombre']) ?></td>
                            <td><?= htmlspecialchars($m['categoria'] ?? '—') ?></td>
                            <td><span class="badge badge-stock-bajo"><?= formatoNumero($m['stock_actual']) ?> <?= htmlspecialchars($m['unidad_medida']) ?></span></td>
                            <td><?= formatoNumero($m['stock_minimo']) ?> <?= htmlspecialchars($m['unidad_medida']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-stat p-3">
            <h5>📋 Últimos movimientos</h5>
            <?php if (empty($ultimosMovimientos)): ?>
                <p class="text-muted mb-0">Aún no hay movimientos registrados.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush mt-2">
                    <?php foreach ($ultimosMovimientos as $mv): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($mv['material_nombre']) ?></strong><br>
                            <small class="text-muted"><?= date('d-m-Y H:i', strtotime($mv['fecha'])) ?></small>
                        </div>
                        <span class="badge <?= $mv['tipo'] === 'entrada' ? 'bg-success' : 'bg-danger' ?>">
                            <?= $mv['tipo'] === 'entrada' ? '+' : '-' ?><?= formatoNumero($mv['cantidad']) ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
