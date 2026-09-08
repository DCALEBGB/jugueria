<?php

require_once '../includes/sesion.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';

define('CARPETA_IMAGENES', '../assets/img/productos/');
define('URL_IMAGENES',     '../assets/img/productos/');

$mensaje     = '';
$tipo_alerta = 'success';

//  ELIMINAR producto ----
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];

    // Primero obtenemos la imagen para borrarla del servidor
    $res = $conexion->query("SELECT imagen FROM menu WHERE id = $id");
    if ($res->num_rows === 1) {
        $img = $res->fetch_assoc()['imagen'];
        eliminarImagen($img, CARPETA_IMAGENES);
    }

    $sql  = "DELETE FROM menu WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensaje = "Producto eliminado correctamente.";
    } else {
        $mensaje = "Error al eliminar el producto.";
        $tipo_alerta = 'danger';
    }
    $stmt->close();
}

// - CAMBIAR disponibilidad
if (isset($_GET['toggle'])) {
    $id  = (int) $_GET['toggle'];
    $sql = "UPDATE menu SET disponible = NOT disponible WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $mensaje = "Disponibilidad actualizada.";
}

// ---- GUARDAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = limpiar($_POST['nombre']);
    $descripcion = limpiar($_POST['descripcion']);
    $precio      = (float) $_POST['precio'];
    $categoria   = (int) $_POST['categoria_id'];
    $disponible  = isset($_POST['disponible']) ? 1 : 0;
    $id_editar   = (int) $_POST['id_editar'];

    // Procesamos la imagen si se subió una nueva
    $nombre_imagen = $_POST['imagen_actual'] ?? null;

    if (!empty($_FILES['imagen']['name'])) {
        $nueva_imagen = subirImagen($_FILES['imagen'], CARPETA_IMAGENES);

        if ($nueva_imagen !== false) {
            // Si había imagen anterior, la borramos
            if (!empty($_POST['imagen_actual'])) {
                eliminarImagen($_POST['imagen_actual'], CARPETA_IMAGENES);
            }
            $nombre_imagen = $nueva_imagen;
        } else {
            $mensaje = "Error al subir la imagen. Verifica el formato (JPG, PNG, WEBP) y tamaño (máx. 2MB).";
            $tipo_alerta = 'danger';
            goto fin_guardado;
        }
    }

    if ($id_editar > 0) {
        $sql  = "UPDATE menu SET nombre=?, descripcion=?, precio=?, categoria_id=?, disponible=?, imagen=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdissi", $nombre, $descripcion, $precio, $categoria, $disponible, $nombre_imagen, $id_editar);
        $accion = "actualizado";
    } else {
        $sql  = "INSERT INTO menu (nombre, descripcion, precio, categoria_id, disponible, imagen) VALUES (?,?,?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdiis", $nombre, $descripcion, $precio, $categoria, $disponible, $nombre_imagen);
        $accion = "agregado";
    }

    if ($stmt->execute()) {
        $mensaje = "Producto {$accion} correctamente.";
    } else {
        $mensaje = "Error al guardar el producto.";
        $tipo_alerta = 'danger';
    }
    $stmt->close();

    fin_guardado:
}

$producto_editar = null;
if (isset($_GET['editar'])) {
    $id = (int) $_GET['editar'];
    $res = $conexion->query("SELECT * FROM menu WHERE id = $id");
    if ($res->num_rows === 1) {
        $producto_editar = $res->fetch_assoc();
    }
}

$productos = $conexion->query("
    SELECT m.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono
    FROM menu m
    LEFT JOIN categorias c ON m.categoria_id = c.id
    ORDER BY m.id DESC
");

// -- Categorías para el select
$categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre");

$titulo_pagina = 'Menú';
$pagina_activa = 'menu';
require_once 'componente/head.php';
require_once 'componente/navbar.php';

?>

<div class="container mt-4">
    <h4>Gestión de Menú</h4>
    <hr>

    <?php if ($mensaje): ?>
        <?= mostrarAlerta($mensaje, $tipo_alerta) ?>
    <?php endif; ?>

    <div class="row">

        <!-- Formulario agregar/editar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header card-header-rosa">
                    <?= $producto_editar ? '✏️ Editar Producto' : '➕ Nuevo Producto' ?>
                </div>
                <div class="card-body">
                    <!--
                        enctype="multipart/form-data" es OBLIGATORIO
                        para poder subir archivos con el formulario
                    -->
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="id_editar"
                               value="<?= $producto_editar ? $producto_editar['id'] : 0 ?>">
                        <!-- Guardamos el nombre de la imagen actual para no perderla si no se cambia -->
                        <input type="hidden" name="imagen_actual"
                               value="<?= $producto_editar ? htmlspecialchars($producto_editar['imagen'] ?? '') : '' ?>">

                        <div class="form-group">
                            <label>Nombre del producto</label>
                            <input type="text" name="nombre" class="form-control"
                                   value="<?= $producto_editar ? htmlspecialchars($producto_editar['nombre']) : '' ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2"><?= $producto_editar ? htmlspecialchars($producto_editar['descripcion']) : '' ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Precio (S/)</label>
                            <input type="number" name="precio" class="form-control"
                                   step="0.50" min="0"
                                   value="<?= $producto_editar ? $producto_editar['precio'] : '' ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Categoría</label>
                            <select name="categoria_id" class="form-control">
                                <option value="">-- Seleccionar --</option>
                                <?php while ($cat = $categorias->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>"
                                        <?= ($producto_editar && $producto_editar['categoria_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= $cat['icono'] ?> <?= htmlspecialchars($cat['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Campo de imagen -->
                        <div class="form-group">
                            <label>Imagen del producto</label>

                            <!-- Si hay imagen actual, la mostramos -->
                            <?php if ($producto_editar && !empty($producto_editar['imagen'])): ?>
                                <div class="mb-2">
                                    <img src="<?= URL_IMAGENES . htmlspecialchars($producto_editar['imagen']) ?>"
                                         alt="Imagen actual"
                                         class="img-thumb"
                                         style="width:100%; height:120px; object-fit:cover; border-radius:8px;">
                                    <small class="text-muted d-block mt-1">Imagen actual — sube una nueva para reemplazarla</small>
                                </div>
                            <?php endif; ?>

                            <input type="file" name="imagen" id="input-imagen"
                                   class="form-control-file"
                                   accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">JPG, PNG o WEBP — Máx. 2MB</small>

                            <!-- Preview de la imagen antes de guardar -->
                            <img id="preview-imagen" src="#" alt="Vista previa">
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="disponible" id="disponible"
                                   class="form-check-input"
                                   <?= (!$producto_editar || $producto_editar['disponible']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="disponible">Disponible</label>
                        </div>

                        <button type="submit" class="btn btn-rosa btn-block">
                            <?= $producto_editar ? 'Actualizar Producto' : 'Agregar Producto' ?>
                        </button>
                        <?php if ($producto_editar): ?>
                            <a href="menu.php" class="btn btn-secondary btn-block mt-1">Cancelar</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabla de productos -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Lista de Productos</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Img</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($productos->num_rows > 0): ?>
                            <?php while ($p = $productos->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($p['imagen'])): ?>
                                        <img src="<?= URL_IMAGENES . htmlspecialchars($p['imagen']) ?>"
                                             class="img-thumb" alt="foto">
                                    <?php else: ?>
                                        <span style="font-size:1.8rem;">
                                            <?= $p['categoria_icono'] ?? '🧃' ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars(substr($p['descripcion'] ?? '', 0, 40)) ?>...</small>
                                </td>
                                <td><?= formatearPrecio($p['precio']) ?></td>
                                <td><?= htmlspecialchars($p['categoria_nombre'] ?? '—') ?></td>
                                <td>
                                    <a href="?toggle=<?= $p['id'] ?>"
                                       class="badge <?= $p['disponible'] ? 'badge-rosa' : 'badge-secondary' ?>"
                                       style="cursor:pointer;">
                                        <?= $p['disponible'] ? 'Disponible' : 'No disponible' ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="?editar=<?= $p['id'] ?>"
                                       class="btn btn-sm btn-warning">Editar</a>
                                    <a href="?eliminar=<?= $p['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">No hay productos registrados.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>


<script>
    document.getElementById('input-imagen').addEventListener('change', function() {
        var preview = document.getElementById('preview-imagen');
        var archivo = this.files[0];

        if (archivo) {
            var lector = new FileReader();
            lector.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            lector.readAsDataURL(archivo);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
<?php require_once 'componente/footer.php'; ?>