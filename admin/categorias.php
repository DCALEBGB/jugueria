<?php
require_once '../includes/sesion.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';

$mensaje    = '';
$tipo_alerta = 'success';

// ELIMINAR 
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];

    // Verificamos si tiene productos asociados
    $check = $conexion->query("SELECT COUNT(*) as total FROM menu WHERE categoria_id = $id");
    $tiene_productos = $check->fetch_assoc()['total'];

    if ($tiene_productos > 0) {
        $mensaje = "No se puede eliminar: esta categoría tiene {$tiene_productos} producto(s) asociado(s).";
        $tipo_alerta = 'warning';
    } else {
        $sql  = "DELETE FROM categorias WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $mensaje = "Categoría eliminada correctamente.";
        } else {
            $mensaje = "Error al eliminar la categoría.";
            $tipo_alerta = 'danger';
        }
        $stmt->close();
    }
}

// GUARDAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = limpiar($_POST['nombre']);
    $descripcion = limpiar($_POST['descripcion']);
    $icono       = limpiar($_POST['icono']);
    $id_editar   = (int) $_POST['id_editar'];

    if (empty($nombre)) {
        $mensaje = "El nombre de la categoría es obligatorio.";
        $tipo_alerta = 'danger';
    } else {
        if ($id_editar > 0) {
            $sql  = "UPDATE categorias SET nombre=?, descripcion=?, icono=? WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("sssi", $nombre, $descripcion, $icono, $id_editar);
            $accion = "actualizada";
        } else {
            $sql  = "INSERT INTO categorias (nombre, descripcion, icono) VALUES (?,?,?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("sss", $nombre, $descripcion, $icono);
            $accion = "creada";
        }

        if ($stmt->execute()) {
            $mensaje = "Categoría {$accion} correctamente.";
            // Limpiamos para no dejar el formulario con datos viejos
            header("Location: categorias.php?ok=" . urlencode($mensaje));
            exit();
        } else {
            $mensaje = "Error al guardar la categoría.";
            $tipo_alerta = 'danger';
        }
        $stmt->close();
    }
}

if (isset($_GET['ok'])) {
    $mensaje = limpiar($_GET['ok']);
}

// Cargar categoría para editar
$categoria_editar = null;
if (isset($_GET['editar'])) {
    $id = (int) $_GET['editar'];
    $res = $conexion->query("SELECT * FROM categorias WHERE id = $id");
    if ($res->num_rows === 1) {
        $categoria_editar = $res->fetch_assoc();
    }
}

// Listar categorías
$categorias = $conexion->query("
    SELECT c.*, COUNT(m.id) AS total_productos
    FROM categorias c
    LEFT JOIN menu m ON m.categoria_id = c.id
    GROUP BY c.id
    ORDER BY c.nombre
");

$iconos_sugeridos = ['🍊','🥤','🍓','⭐','🍋','🍇','🥭','🍍','🍌','🍉','🥝','🍑'];

$titulo_pagina = 'Categorías';
$pagina_activa = 'categorias';
require_once 'componente/head.php';
require_once 'componente/navbar.php';

?>


<div class="container mt-4">
    <h4>Gestión de Categorías</h4>
    <hr>

    <?php if ($mensaje): ?>
        <?= mostrarAlerta($mensaje, $tipo_alerta) ?>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-4">
            <div class="card">
                <div class="card-header card-header-rosa">
                    <?= $categoria_editar ? '✏️ Editar Categoría' : '➕ Nueva Categoría' ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id_editar"
                               value="<?= $categoria_editar ? $categoria_editar['id'] : 0 ?>">

                        <div class="form-group">
                            <label>Nombre de la categoría</label>
                            <input type="text" name="nombre" class="form-control"
                                   value="<?= $categoria_editar ? htmlspecialchars($categoria_editar['nombre']) : '' ?>"
                                   placeholder="Ej: Jugos Naturales"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Descripción <small class="text-muted">(opcional)</small></label>
                            <textarea name="descripcion" class="form-control" rows="2"
                                      placeholder="Breve descripción..."><?= $categoria_editar ? htmlspecialchars($categoria_editar['descripcion']) : '' ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Ícono (emoji)</label>
                            <input type="text" name="icono" id="campo-icono" class="form-control"
                                   value="<?= $categoria_editar ? htmlspecialchars($categoria_editar['icono']) : '🍃' ?>"
                                   maxlength="5">
                            <div class="mt-2">
                                <small class="text-muted">Selección rápida:</small><br>
                                <?php foreach ($iconos_sugeridos as $emoji): ?>
                                    <span class="icono-opcion"
                                          onclick="document.getElementById('campo-icono').value='<?= $emoji ?>'"
                                          style="cursor:pointer; font-size:1.4rem; margin:2px; display:inline-block;">
                                        <?= $emoji ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-rosa btn-block">
                            <?= $categoria_editar ? 'Actualizar' : 'Crear Categoría' ?>
                        </button>
                        <?php if ($categoria_editar): ?>
                            <a href="categorias.php" class="btn btn-secondary btn-block mt-1">Cancelar</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Lista de Categorías</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Ícono</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Productos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($categorias->num_rows > 0): ?>
                            <?php while ($c = $categorias->fetch_assoc()): ?>
                            <tr>
                                <td><?= $c['id'] ?></td>
                                <td style="font-size:1.4rem;"><?= $c['icono'] ?></td>
                                <td><?= htmlspecialchars($c['nombre']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($c['descripcion'] ?? '—') ?></td>
                                <td>
                                    <span class="badge badge-secondary"><?= $c['total_productos'] ?></span>
                                </td>
                                <td>
                                    <a href="?editar=<?= $c['id'] ?>"
                                       class="btn btn-sm btn-warning">Editar</a>
                                    <a href="?eliminar=<?= $c['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Eliminar esta categoría?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">No hay categorías.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="alert alert-light mt-3 small">
                ℹ️ No se puede eliminar una categoría que tenga productos asociados. Primero reasigna o elimina esos productos.
            </div>
        </div>

    </div>
</div>

<?php require_once 'componente/footer.php'; ?>