<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material_id = (int)$_POST['material_id'];
    $tipo = $_POST['tipo'];
    $cantidad = (float)$_POST['cantidad'];
    $obra_destino = trim($_POST['obra_destino']);
    $observacion = trim($_POST['observacion']);

    if ($material_id <= 0 || $cantidad <= 0 || !in_array($tipo, ['entrada', 'salida'])) {
        setMensaje('Revisa los datos del movimiento: material y cantidad son obligatorios.', 'danger');
    } else {
        // Verificar stock disponible si es salida
        $stmt = $pdo->prepare("SELECT stock_actual FROM materiales WHERE id = ?");
        $stmt->execute([$material_id]);
        $stockActual = (float)$stmt->fetchColumn();

        if ($tipo === 'salida' && $cantidad > $stockActual) {
            setMensaje('No hay stock suficiente para esta salida. Stock disponible: ' . formatoNumero($stockActual), 'danger');
        } else {
            $pdo->beginTransaction();
            try {
                // Registrar el movimiento
                $stmt = $pdo->prepare("INSERT INTO movimientos (material_id, tipo, cantidad, obra_destino, observacion) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$material_id, $tipo, $cantidad, $obra_destino ?: null, $observacion ?: null]);

                // Actualizar el stock del material
                if ($tipo === 'entrada') {
                    $stmt = $pdo->prepare("UPDATE materiales SET stock_actual = stock_actual + ? WHERE id = ?");
                } else {
                    $stmt = $pdo->prepare("UPDATE materiales SET stock_actual = stock_actual - ? WHERE id = ?");
                }
                $stmt->execute([$cantidad, $material_id]);

                $pdo->commit();
                setMensaje('Movimiento registrado y stock actualizado correctamente.');
                header('Location: listar.php');
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                setMensaje('Error al registrar el movimiento: ' . $e->getMessage(), 'danger');
            }
        }
    }
}

$materiales = $pdo->query("SELECT * FROM materiales ORDER BY nombre")->fetchAll();

require_once '../includes/header.php';
?>

<h3 class="mb-4">Registrar movimiento</h3>

<div class="card card-stat p-4" style="max-width: 700px;">
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Material *</label>
            <select name="material_id" class="form-select" required>
                <option value="">-- Selecciona un material --</option>
                <?php foreach ($materiales as $m): ?>
                    <option value="<?= $m['id'] ?>">
                        <?= htmlspecialchars($m['nombre']) ?> (stock: <?= formatoNumero($m['stock_actual']) ?> <?= htmlspecialchars($m['unidad_medida']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tipo de movimiento *</label>
                <select name="tipo" class="form-select" required>
                    <option value="entrada">Entrada (ingreso de material)</option>
                    <option value="salida">Salida (uso en obra)</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Cantidad *</label>
                <input type="number" step="0.01" name="cantidad" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Obra destino (opcional)</label>
            <input type="text" name="obra_destino" class="form-control" placeholder="Ej: Proyecto Edificio Las Condes">
        </div>

        <div class="mb-3">
            <label class="form-label">Observación (opcional)</label>
            <textarea name="observacion" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Registrar</button>
        <a href="listar.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
