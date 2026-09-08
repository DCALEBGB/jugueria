<?php
require_once '../includes/sesion.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';



$total_usuarios    = $conexion->query("SELECT COUNT(*) as t FROM usuarios WHERE activo = 1")->fetch_assoc()['t'];
$total_productos   = $conexion->query("SELECT COUNT(*) as t FROM menu")->fetch_assoc()['t'];
$total_disponibles = $conexion->query("SELECT COUNT(*) as t FROM menu WHERE disponible = 1")->fetch_assoc()['t'];
$total_categorias  = $conexion->query("SELECT COUNT(*) as t FROM categorias")->fetch_assoc()['t'];

$titulo_pagina = 'Dashboard';
$pagina_activa = 'inicio';
require_once 'componente/head.php';
require_once 'componente/navbar.php';
?>

<div class="container mt-4">
    <h4>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> 👋</h4>
    <p class="text-muted">Panel de control — FrutaFresh</p>
    <hr>

    <div class="row">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h2><?= $total_productos ?></h2>
                    <p class="mb-0 text-muted">Productos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h2><?= $total_disponibles ?></h2>
                    <p class="mb-0 text-muted">Disponibles</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h2><?= $total_categorias ?></h2>
                    <p class="mb-0 text-muted">Categorías</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <h2><?= $total_usuarios ?></h2>
                    <p class="mb-0 text-muted">Usuarios</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6><i class="fas fa-tags text-muted"></i> Categorías</h6>
                    <p class="text-muted small">Gestiona las categorías del menú.</p>
                    <a href="categorias.php" class="btn btn-rosa btn-sm">
                        <i class="fas fa-arrow-right"></i> Ir a Categorías
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6><i class="fas fa-utensils text-muted"></i> Menú</h6>
                    <p class="text-muted small">Agrega, edita o elimina productos.</p>
                    <a href="menu.php" class="btn btn-rosa btn-sm">
                        <i class="fas fa-arrow-right"></i> Ir a Menú
                    </a>
                </div>
            </div>
        </div>
        <?php if (esAdmin()): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6><i class="fas fa-users text-muted"></i> Usuarios</h6>
                    <p class="text-muted small">Administra los usuarios del sistema.</p>
                    <a href="usuarios.php" class="btn btn-rosa btn-sm">
                        <i class="fas fa-arrow-right"></i> Ir a Usuarios
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'componente/footer.php'; ?>