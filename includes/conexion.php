<?php

define('DB_HOST',     'localhost');
define('DB_USUARIO',  'root');
define('DB_PASSWORD', '');
define('DB_NOMBRE',   'jugueria_db');

$conexion = new mysqli(DB_HOST, DB_USUARIO, DB_PASSWORD, DB_NOMBRE);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>