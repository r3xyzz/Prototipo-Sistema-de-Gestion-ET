<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario - Constructora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= isset($base) ? $base : '' ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= isset($base) ? $base : '' ?>index.php">🏗️ Constructora - Inventario</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= isset($base) ? $base : '' ?>index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= isset($base) ? $base : '' ?>materiales/listar.php">Materiales</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= isset($base) ? $base : '' ?>movimientos/listar.php">Movimientos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= isset($base) ? $base : '' ?>categorias/listar.php">Categorías</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= isset($base) ? $base : '' ?>proveedores/listar.php">Proveedores</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-4 mb-5">
<?php if (!empty($_SESSION['mensaje'])): ?>
    <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'success' ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['mensaje']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
<?php endif; ?>
