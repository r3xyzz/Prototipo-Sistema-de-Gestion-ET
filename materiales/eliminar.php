<?php
session_start();
require_once '../config/db.php';
require_once '../includes/funciones.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM materiales WHERE id = ?");
    $stmt->execute([$id]);
    setMensaje('Material eliminado correctamente.');
} else {
    setMensaje('Material no válido.', 'danger');
}

header('Location: listar.php');
exit;
