<?php

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

$sql = "
    SELECT m.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono
    FROM menu m
    LEFT JOIN categorias c ON m.categoria_id = c.id
    WHERE m.disponible = 1
    ORDER BY c.nombre, m.nombre
";

$resultado = $conexion->query($sql);

$categorias_menu = [];
while ($fila = $resultado->fetch_assoc()) {
    $key = $fila['categoria_nombre'] ?? 'Sin categoría';
    if (!isset($categorias_menu[$key])) {
        $categorias_menu[$key] = [
            'icono'     => $fila['categoria_icono'] ?? '🍃',
            'productos' => []
        ];
    }
    $categorias_menu[$key]['productos'][] = $fila;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menú del Día — FrutaFresh 🧃</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="fondo-publico">

<header class="header-publico">
    <h1 class="display-5 font-weight-bold">🧃 FrutaFresh</h1>
    <p class="lead mb-1">Jugos naturales y ensaladas de fruta frescas</p>
    <small>📍 Jr. Los Frutales 123 &nbsp;|&nbsp; ⏰ Lunes a Domingo 7am – 8pm</small>
</header>

<div class="container my-4">

    <div class="text-center mb-4">
        <h5 style="color: #EF007E;">✨ Menú del día</h5>
        <p class="text-muted">
            <?php
            $dias   = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
            $meses  = ['enero','febrero','marzo','abril','mayo','junio',
                       'julio','agosto','septiembre','octubre','noviembre','diciembre'];
            $hoy    = new DateTime();
            echo $dias[(int)$hoy->format('w')] . ' ' .
                 $hoy->format('d') . ' de ' .
                 $meses[(int)$hoy->format('n') - 1] . ' del ' .
                 $hoy->format('Y');
            ?>
        </p>
    </div>

    <?php if (empty($categorias_menu)): ?>
        <div class="alert alert-info text-center">
            Por el momento no hay productos disponibles. ¡Vuelve pronto! 😊
        </div>
    <?php else: ?>

        <?php foreach ($categorias_menu as $nombre_cat => $data): ?>

            <h5 class="titulo-categoria">
                <?= $data['icono'] ?> <?= htmlspecialchars($nombre_cat) ?>
            </h5>

            <div class="row mb-4">
                <?php foreach ($data['productos'] as $p): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                    <div class="card h-100 tarjeta-producto">
                        <?php if (!empty($p['imagen'])): ?>
                            <img src="assets/img/productos/<?= htmlspecialchars($p['imagen']) ?>"
                                 class="img-producto"
                                 alt="<?= htmlspecialchars($p['nombre']) ?>">
                        <?php else: ?>
                            <div class="img-placeholder">
                                <?= $data['icono'] ?>
                            </div>
                        <?php endif; ?>

                        <div class="card-body pb-1">
                            <h6 class="card-title mb-1">
                                <?= htmlspecialchars($p['nombre']) ?>
                            </h6>
                            <p class="card-text text-muted" style="font-size:0.82rem;">
                                <?= htmlspecialchars($p['descripcion'] ?? '') ?>
                            </p>
                        </div>

                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <span class="precio-producto">
                                <?= formatearPrecio($p['precio']) ?>
                            </span>
                            <span class="badge badge-rosa">Disponible</span>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>
</div>

<div class="footer-publico">
    <p class="mb-1">🧃 <strong>FrutaFresh</strong> — Jugos naturales con amor</p>
    <small>
        ¿Eres del personal?
        <a href="login.php" style="color:#EF007E;">Acceder al panel</a>
    </small>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>