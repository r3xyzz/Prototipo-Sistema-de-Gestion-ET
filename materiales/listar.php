<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

$materiales = $pdo->query("
    SELECT m.*, c.nombre AS categoria, p.nombre AS proveedor
    FROM materiales m
    LEFT JOIN categorias c ON m.categoria_id = c.id
    LEFT JOIN proveedores p ON m.proveedor_id = p.id
    ORDER BY m.nombre ASC
")->fetchAll();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Materiales</h3>
    <a href="agregar.php" class="btn btn-primary">+ Nuevo material</a>
</div>

<div class="card card-stat p-3">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Proveedor</th>
                <th>Stock</th>
                <th>Precio unitario</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($materiales)): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">No hay materiales registrados aún.</td></tr>
            <?php endif; ?>
            <?php foreach ($materiales as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['nombre']) ?></td>
                <td><?= htmlspecialchars($m['categoria'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['proveedor'] ?? '—') ?></td>
                <td><?= formatoNumero($m['stock_actual']) ?> <?= htmlspecialchars($m['unidad_medida']) ?></td>
                <td><?= formatoMoneda($m['precio_unitario']) ?></td>
                <td>
                    <?php if ($m['stock_actual'] <= $m['stock_minimo']): ?>
                        <span class="badge badge-stock-bajo">Stock bajo</span>
                    <?php else: ?>
                        <span class="badge badge-stock-ok">OK</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <a href="editar.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <a href="eliminar.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este material? Esta acción no se puede deshacer.');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
