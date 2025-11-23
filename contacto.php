<?php
// Iniciar sesión para poder usar un token para la seguridad
session_start();

// Generar token si no existe
if (empty($_SESSION["token_formulario"])) {
    $_SESSION["token_formulario"] = bin2hex(random_bytes(16));
}
$token_formulario = $_SESSION["token_formulario"];

// Mensajes de éxito y error
$mensaje_exito = "";
$mensaje_error = "";

if (isset($_GET["exito"]) && $_GET["exito"] == "1") {
    $mensaje_exito = "Tu mensaje se ha enviado correctamente. ¡Gracias por contactarme!";
}

if (isset($_GET["error"]) && $_GET["error"] == "1") {
    $mensaje_error = "Hubo un problema al enviar tu mensaje. Por favor, inténtalo de nuevo.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>Formulario de contacto</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="contacto.php">Contacto</a>
        </nav>
    </header>

    <main>
        <section id="contacto">
            <h2>Escríbeme</h2>

            <?php if ($mensaje_exito != ""): ?>
                <p class="mensaje-exito"><?php echo htmlspecialchars($mensaje_exito, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <?php if ($mensaje_error != ""): ?>
                <p class="mensaje-error"><?php echo htmlspecialchars($mensaje_error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form action="procesar_contacto.php" method="post">
                <label for="nombre">Nombre:</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    required 
                    minlength="3" 
                    maxlength="100">

                <label for="correo">Correo electrónico:</label>
                <input 
                    type="email" 
                    id="correo" 
                    name="correo" 
                    required 
                    maxlength="100">

                <label for="mensaje">Mensaje:</label>
                <textarea 
                    id="mensaje" 
                    name="mensaje" 
                    rows="5" 
                    required 
                    maxlength="1000"></textarea>

                <!-- Token -->
                <input type="hidden" name="token" value="<?php echo $token_formulario; ?>">

                <button type="submit">Enviar mensaje</button>
            </form>
        </section>
    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> - Mi sitio personal</p>
    </footer>

</body>
</html>
