<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

$movimientos = $pdo->query("
    SELECT mv.*, m.nombre AS material_nombre, m.unidad_medida
    FROM movimientos mv
    JOIN materiales m ON mv.material_id = m.id
    ORDER BY mv.fecha DESC
")->fetchAll();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Movimientos de inventario</h3>
    <a href="registrar.php" class="btn btn-primary">+ Registrar movimiento</a>
</div>

<div class="card card-stat p-3">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Material</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Obra destino</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($movimientos)): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">Aún no hay movimientos registrados.</td></tr>
            <?php endif; ?>
            <?php foreach ($movimientos as $mv): ?>
            <tr>
                <td><?= date('d-m-Y H:i', strtotime($mv['fecha'])) ?></td>
                <td><?= htmlspecialchars($mv['material_nombre']) ?></td>
                <td>
                    <?php if ($mv['tipo'] === 'entrada'): ?>
                        <span class="badge bg-success">Entrada</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Salida</span>
                    <?php endif; ?>
                </td>
                <td><?= formatoNumero($mv['cantidad']) ?> <?= htmlspecialchars($mv['unidad_medida']) ?></td>
                <td><?= htmlspecialchars($mv['obra_destino'] ?? '—') ?></td>
                <td><?= htmlspecialchars($mv['observacion'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
