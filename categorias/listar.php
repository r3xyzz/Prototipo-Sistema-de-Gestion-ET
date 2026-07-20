<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    if ($nombre !== '') {
        $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion ?: null]);
        setMensaje('Categoría agregada correctamente.');
    } else {
        setMensaje('El nombre de la categoría es obligatorio.', 'danger');
    }
    header('Location: listar.php');
    exit;
}

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
    $stmt->execute([$id]);
    setMensaje('Categoría eliminada.');
    header('Location: listar.php');
    exit;
}

$categorias = $pdo->query("
    SELECT c.*, COUNT(m.id) AS total_materiales
    FROM categorias c
    LEFT JOIN materiales m ON m.categoria_id = c.id
    GROUP BY c.id
    ORDER BY c.nombre
")->fetchAll();

require_once '../includes/header.php';
?>

<h3 class="mb-4">Categorías</h3>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-stat p-4">
            <h5>Nueva categoría</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-stat p-3">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Nombre</th><th>Descripción</th><th>Materiales</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($categorias)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No hay categorías registradas.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= htmlspecialchars($c['descripcion'] ?? '—') ?></td>
                        <td><?= (int)$c['total_materiales'] ?></td>
                        <td class="text-end">
                            <a href="?eliminar=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta categoría?');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
