<?php

if (!isset($pagina_activa)) {
    $pagina_activa = 'inicio';
}

function nav_activo($pagina, $actual) {
    return $pagina === $actual ? 'active' : '';
}
?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-rosa">
    <a class="navbar-brand" href="dashboard.php">🧃 FrutaFresh</a>

    <button class="navbar-toggler" type="button"
            data-toggle="collapse" data-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

        <ul class="navbar-nav mr-auto">

            <li class="nav-item <?= nav_activo('inicio', $pagina_activa) ?>">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Inicio
                </a>
            </li>

            <li class="nav-item <?= nav_activo('categorias', $pagina_activa) ?>">
                <a class="nav-link" href="categorias.php">
                    <i class="fas fa-tags"></i> Categorías
                </a>
            </li>

            <li class="nav-item <?= nav_activo('menu', $pagina_activa) ?>">
                <a class="nav-link" href="menu.php">
                    <i class="fas fa-utensils"></i> Menú
                </a>
            </li>

            <?php if (esAdmin()): ?>
            <li class="nav-item <?= nav_activo('usuarios', $pagina_activa) ?>">
                <a class="nav-link" href="usuarios.php">
                    <i class="fas fa-users"></i> Usuarios
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="fas fa-eye"></i> Ver Menú Público
                </a>
            </li>

        </ul>

        <ul class="navbar-nav">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-circle-user"></i>
                    <?= htmlspecialchars($_SESSION['nombre']) ?>
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-right-from-bracket"></i> Salir
                </a>
            </li>
        </ul>

    </div>
</nav>