<?php
// Iniciar sesión para poder usar el token del formulario
session_start();

// Coloco la conexión a la base de datos
require_once "conexion.php";

// Validar que el formulario haya llegado por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verifico el token
    if (
        !isset($_POST["token"]) ||
        !isset($_SESSION["token_formulario"]) ||
        $_POST["token"] !== $_SESSION["token_formulario"]
    ) {
        // Si el token no existe o no coincide, se considera error
        header("Location: contacto.php?error=1");
        exit;
    }

    // Se recuperan datos del formulario (si no llegan, se deja en vacío)
    $nombre  = isset($_POST["nombre"])  ? trim($_POST["nombre"])  : "";
    $correo  = isset($_POST["correo"])  ? trim($_POST["correo"])  : "";
    $mensaje = isset($_POST["mensaje"]) ? trim($_POST["mensaje"]) : ""; 
    $nombre  = strip_tags($nombre);
    $correo  = strip_tags($correo);
    $mensaje = strip_tags($mensaje);

    $hay_error = false;

    //  en el servidor se valida

    // Validar nombre: no vacío, mínimo 3 y máximo 100 caracteres
    if ($nombre == "" || strlen($nombre) < 3 || strlen($nombre) > 100) {
        $hay_error = true;
    }

    // Validar correo con filter_var y longitud máxima
    if ($correo == "" || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 100) {
        $hay_error = true;
    }

    // Validar mensaje: no vacío y longitud máxima
    if ($mensaje == "" || strlen($mensaje) > 1000) {
        $hay_error = true;
    }

    if ($hay_error) {
        header("Location: contacto.php?error=1");
        exit;
    }

    // consulta para insertar datos
    $nombre_limpio  = mysqli_real_escape_string($conexion, $nombre);
    $correo_limpio  = mysqli_real_escape_string($conexion, $correo);
    $mensaje_limpio = mysqli_real_escape_string($conexion, $mensaje);
    $fecha_actual   = date("Y-m-d H:i:s");

    $sql_insertar = "
        INSERT INTO mensajes_contacto (nombre, correo, mensaje, fecha_registro)
        VALUES ('$nombre_limpio', '$correo_limpio', '$mensaje_limpio', '$fecha_actual')
    ";

    $resultado = mysqli_query($conexion, $sql_insertar);

    if ($resultado) {
        
        // Se redirige con el mensaje de confirmación
        header("Location: contacto.php?exito=1");
        exit;
    } else {
        // En caso de error al insertar, se envía mensaje sin deatlles
        header("Location: contacto.php?error=1");
        exit;
    }

} else {
    // Si entran a este archivo sin enviar formulario, redirigir
    header("Location: contacto.php");
    exit;
}
?>
