<?php

session_start();

require_once 'includes/conexion.php';
require_once 'includes/funciones.php';

if (isset($_SESSION['usuario_id'])) {
    redirigir('admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = limpiar($_POST['email']);
    $password = $_POST['password'];

    $sql  = "SELECT * FROM usuarios WHERE email = ? AND activo = 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['rol']        = $usuario['rol'];
            redirigir('admin/dashboard.php');
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No existe una cuenta con ese correo.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión — FrutaFresh</title>
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="fondo-login">

<div class="container">
    <div class="row justify-content-center" style="margin-top: 80px;">
        <div class="col-md-5">

            <div class="text-center mb-4">
                <h2 style="color: #EF007E; font-weight: bold;">🧃 FrutaFresh</h2>
                <p class="text-muted">Sistema de Gestión</p>
            </div>

            <div class="card shadow card-login">
                <div class="card-header card-header-rosa text-center">
                    <strong>Iniciar Sesión</strong>
                </div>
                <div class="card-body">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control"
                                   placeholder="correo@ejemplo.com"
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="••••••••"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-rosa btn-block">
                            Ingresar al sistema
                        </button>
                    </form>

                </div>
                <div class="card-footer text-center bg-white">
                    <small><a href="index.php" style="color:#EF007E;">← Ver menú público</a></small>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>