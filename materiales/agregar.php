<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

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
        $stmt = $pdo->prepare("INSERT INTO materiales (nombre, categoria_id, proveedor_id, unidad_medida, stock_actual, stock_minimo, precio_unitario)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $categoria_id, $proveedor_id, $unidad_medida, $stock_actual, $stock_minimo, $precio_unitario]);
        setMensaje('Material agregado correctamente.');
        header('Location: listar.php');
        exit;
    }
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
$proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();

require_once '../includes/header.php';
?>

<h3 class="mb-4">Nuevo material</h3>

<div class="card card-stat p-4" style="max-width: 700px;">
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre del material *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-select">
                    <option value="">-- Sin categoría --</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Proveedor</label>
                <select name="proveedor_id" class="form-select">
                    <option value="">-- Sin proveedor --</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Unidad de medida *</label>
                <input type="text" name="unidad_medida" class="form-control" placeholder="saco, kg, m3, unidad..." required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock inicial</label>
                <input type="number" step="0.01" name="stock_actual" class="form-control" value="0">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock mínimo</label>
                <input type="number" step="0.01" name="stock_minimo" class="form-control" value="0">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio unitario</label>
            <input type="number" step="0.01" name="precio_unitario" class="form-control" value="0">
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
