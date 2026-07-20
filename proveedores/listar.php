<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';
$base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $contacto = trim($_POST['contacto']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    if ($nombre !== '') {
        $stmt = $pdo->prepare("INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $contacto ?: null, $telefono ?: null, $email ?: null]);
        setMensaje('Proveedor agregado correctamente.');
    } else {
        setMensaje('El nombre del proveedor es obligatorio.', 'danger');
    }
    header('Location: listar.php');
    exit;
}

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    setMensaje('Proveedor eliminado.');
    header('Location: listar.php');
    exit;
}

$proveedores = $pdo->query("
    SELECT p.*, COUNT(m.id) AS total_materiales
    FROM proveedores p
    LEFT JOIN materiales m ON m.proveedor_id = p.id
    GROUP BY p.id
    ORDER BY p.nombre
")->fetchAll();

require_once '../includes/header.php';
?>

<h3 class="mb-4">Proveedores</h3>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-stat p-4">
            <h5>Nuevo proveedor</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Persona de contacto</label>
                    <input type="text" name="contacto" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-stat p-3">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Nombre</th><th>Contacto</th><th>Teléfono</th><th>Materiales</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($proveedores)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No hay proveedores registrados.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($proveedores as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['contacto'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($p['telefono'] ?? '—') ?></td>
                        <td><?= (int)$p['total_materiales'] ?></td>
                        <td class="text-end">
                            <a href="?eliminar=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este proveedor?');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
