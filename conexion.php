<?php
// Conexión a la base
define('DB_HOST', '127.0.0.1:3307');
define('DB_NAME', 'sitio_personal');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('America/Guayaquil');

$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// VerificO si hay errores
if ($conexion->connect_errno) {
    die('Error de conexión a la BD: ' . $conexion->connect_error);
}

// Especifico la codificacion
$conexion->set_charset('utf8mb4');
?>
