<?php

require_once '../includes/sesion.php';
require_once '../includes/conexion.php';
require_once '../includes/funciones.php';

if (!esAdmin()) {
    redirigir('dashboard.php');
}

$mensaje     = '';
$tipo_alerta = 'success';

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];

    if ($id === (int) $_SESSION['usuario_id']) {
        $mensaje     = "No puedes eliminar tu propio usuario.";
        $tipo_alerta = 'warning';
    } else {
        $sql  = "UPDATE usuarios SET activo = 0 WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $mensaje = "Usuario desactivado correctamente.";
        } else {
            $mensaje     = "Error al desactivar el usuario.";
            $tipo_alerta = 'danger';
        }
        $stmt->close();
    }
}

//  GUARDAR usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = limpiar($_POST['nombre']);
    $email     = limpiar($_POST['email']);
    $rol       = limpiar($_POST['rol']);
    $id_editar = (int) $_POST['id_editar'];

    if ($id_editar > 0) {
        // Editar: actualizamos contraseña solo si se escribió una nueva
        if (!empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql  = "UPDATE usuarios SET nombre=?, email=?, password=?, rol=? WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssssi", $nombre, $email, $hash, $rol, $id_editar);
        } else {
            $sql  = "UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("sssi", $nombre, $email, $rol, $id_editar);
        }
        $accion = "actualizado";
    } else {
        // Crear nuevo usuario
        if (empty($_POST['password'])) {
            $mensaje     = "La contraseña es obligatoria para nuevos usuarios.";
            $tipo_alerta = 'danger';
            goto fin_proceso;
        }
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql  = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?,?,?,?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $email, $hash, $rol);
        $accion = "creado";
    }

    if ($stmt->execute()) {
        $mensaje = "Usuario {$accion} correctamente.";
    } else {
        $mensaje     = "Error: ese correo ya está registrado.";
        $tipo_alerta = 'danger';
    }
    $stmt->close();

    fin_proceso:
}

// Cargar usuario para editar 
$usuario_editar = null;
if (isset($_GET['editar'])) {
    $id  = (int) $_GET['editar'];
    $res = $conexion->query("SELECT * FROM usuarios WHERE id = $id AND activo = 1");
    if ($res->num_rows === 1) {
        $usuario_editar = $res->fetch_assoc();
    }
}

// Listar usuarios activos
$usuarios = $conexion->query("SELECT * FROM usuarios WHERE activo = 1 ORDER BY id DESC");

$titulo_pagina = 'Usuarios';
$pagina_activa = 'usuarios';
require_once 'componente/head.php';
require_once 'componente/navbar.php';

?>

<div class="container mt-4">
    <h4>Gestión de Usuarios</h4>
    <hr>

    <?php if ($mensaje): ?>
        <?= mostrarAlerta($mensaje, $tipo_alerta) ?>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-4">
            <div class="card">

                <div class="card-header card-header-rosa">
                    <?= $usuario_editar ? '✏️ Editar Usuario' : '➕ Nuevo Usuario' ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id_editar"
                               value="<?= $usuario_editar ? $usuario_editar['id'] : 0 ?>">

                        <div class="form-group">
                            <label>Nombre completo</label>
                            <input type="text" name="nombre" class="form-control"
                                   value="<?= $usuario_editar ? htmlspecialchars($usuario_editar['nombre']) : '' ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Correo electrónico</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= $usuario_editar ? htmlspecialchars($usuario_editar['email']) : '' ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>
                                Contraseña
                                <?php if ($usuario_editar): ?>
                                    <small class="text-muted">(dejar vacío para no cambiar)</small>
                                <?php endif; ?>
                            </label>
                            <input type="password" name="password" class="form-control"
                                   <?= !$usuario_editar ? 'required' : '' ?>>
                        </div>

                        <div class="form-group">
                            <label>Rol</label>
                            <select name="rol" class="form-control">
                                <option value="empleado"
                                    <?= ($usuario_editar && $usuario_editar['rol'] === 'empleado') ? 'selected' : '' ?>>
                                    Empleado
                                </option>
                                <option value="admin"
                                    <?= ($usuario_editar && $usuario_editar['rol'] === 'admin') ? 'selected' : '' ?>>
                                    Administrador
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-rosa btn-block">
                            <?= $usuario_editar ? 'Actualizar' : 'Crear Usuario' ?>
                        </button>

                        <?php if ($usuario_editar): ?>
                            <a href="usuarios.php" class="btn btn-secondary btn-block mt-1">
                                Cancelar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Usuarios del Sistema</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($usuarios->num_rows > 0): ?>
                            <?php while ($u = $usuarios->fetch_assoc()): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nombre']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <span class="badge <?= $u['rol'] === 'admin' ? 'badge-rosa' : 'badge-secondary' ?>">
                                        <?= ucfirst($u['rol']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?editar=<?= $u['id'] ?>"
                                       class="btn btn-sm btn-warning">Editar</a>

                                    <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                                        <a href="?eliminar=<?= $u['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('¿Desactivar este usuario?')">
                                            Eliminar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'componente/footer.php'; ?>