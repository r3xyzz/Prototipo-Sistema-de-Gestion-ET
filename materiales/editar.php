<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM materiales WHERE id = ?");
$stmt->execute([$id]);
$material = $stmt->fetch();

if (!$material) {
    setMensaje('Material no encontrado.', 'danger');
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $categoria_id = $_POST['categoria_id'] ?: null;
    $proveedor_id = $_POST['proveedor_id'] ?: null;
    $unidad_medida = trim($_POST['unidad_medida']);
    $stock_actual = (float)$_POST['stock_actual'];
    $stock_minimo = (float)$_POST['stock_minimo'];
    $precio_unitario = (float)$_POST['precio_unitario'];

    if ($nombre === '' || $unidad_medida === '') {
        setMensaje('El nombre y la unidad de medida son obligatorios.', 'danger');
    } else {
        $stmt = $pdo->prepare("UPDATE materiales SET nombre=?, categoria_id=?, proveedor_id=?, unidad_medida=?, stock_actual=?, stock_minimo=?, precio_unitario=? WHERE id=?");
        $stmt->execute([$nombre, $categoria_id, $proveedor_id, $unidad_medida, $stock_actual, $stock_minimo, $precio_unitario, $id]);
        setMensaje('Material actualizado correctamente.');
        header('Location: listar.php');
        exit;
    }
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
$proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();

require_once '../includes/header.php';
?>

<h3 class="mb-4">Editar material</h3>

<div class="card card-stat p-4" style="max-width: 700px;">
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre del material *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($material['nombre']) ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-select">
                    <option value="">-- Sin categoría --</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $material['categoria_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Proveedor</label>
                <select name="proveedor_id" class="form-select">
                    <option value="">-- Sin proveedor --</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $material['proveedor_id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Unidad de medida *</label>
                <input type="text" name="unidad_medida" class="form-control" value="<?= htmlspecialchars($material['unidad_medida']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock actual</label>
                <input type="number" step="0.01" name="stock_actual" class="form-control" value="<?= $material['stock_actual'] ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock mínimo</label>
                <input type="number" step="0.01" name="stock_minimo" class="form-control" value="<?= $material['stock_minimo'] ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio unitario</label>
            <input type="number" step="0.01" name="precio_unitario" class="form-control" value="<?= $material['precio_unitario'] ?>">
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <a href="listar.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
