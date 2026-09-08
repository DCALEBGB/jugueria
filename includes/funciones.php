<?php

function limpiar($dato) {
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}

function mostrarAlerta($mensaje, $tipo = 'success') {
    echo "<div class='alert alert-{$tipo} alert-dismissible fade show' role='alert'>
              {$mensaje}
              <button type='button' class='close' data-dismiss='alert'>
                  <span>&times;</span>
              </button>
          </div>";
}

function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function redirigir($url) {
    header("Location: " . $url);
    exit();
}


function formatearPrecio($precio) {
    return "S/ " . number_format($precio, 2);
}

function subirImagen($archivo, $carpeta_destino) {

    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $extensiones_ok   = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $tipo_real = mime_content_type($archivo['tmp_name']);
    if (!in_array($tipo_real, $tipos_permitidos)) {
        return false;
    }

    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $extensiones_ok)) {
        return false;
    }

    // Verificamos el tamaño (máximo 2MB)
    if ($archivo['size'] > 2 * 1024 * 1024) {
        return false;
    }

    if (!is_dir($carpeta_destino)) {
        mkdir($carpeta_destino, 0755, true);
    }

    $nombre_archivo = uniqid('img_') . '.' . $extension;
    $ruta_final     = $carpeta_destino . $nombre_archivo;

    if (move_uploaded_file($archivo['tmp_name'], $ruta_final)) {
        return $nombre_archivo;
    }

    return false;
}

function eliminarImagen($nombre_archivo, $carpeta) {
    if (!empty($nombre_archivo)) {
        $ruta = $carpeta . $nombre_archivo;
        if (file_exists($ruta)) {
            unlink($ruta);
        }
    }
}
?>