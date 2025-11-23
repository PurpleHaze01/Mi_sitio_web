<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sitio Personal</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
        crossorigin="anonymous"> 
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header class="bg-primary text-white p-3 mb-4">
        <h1 class="text-center">Bienvenido a mi página personal</h1>
        <nav class="text-center">
            <a href="index.php" class="text-white me-3 fw-bold">Inicio</a>
            <a href="contacto.php" class="text-white fw-bold">Contacto</a>
        </nav>
    </header>

    <main class="container">

        <!-- Sección de presentación -->
        <section id="presentacion" class="mb-5 text-center">
            <h2 class="mb-4">Sobre mí</h2>

            <!-- Carrusel Bootstrap circular -->
            <div id="carruselPerfil" class="carousel slide carrusel-perfil mx-auto" 
                 data-bs-ride="carousel" data-bs-interval="2000">

                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="mi_foto1.jpeg" class="d-block w-100" alt="Foto 1">
                    </div>
                    <div class="carousel-item">
                        <img src="mi_foto2.jpeg" class="d-block w-100" alt="Foto 2">
                    </div>
                    <div class="carousel-item">
                        <img src="mi_foto3.jpeg" class="d-block w-100" alt="Foto 3">
                    </div>
                </div>

                <!-- Controles -->
                <button class="carousel-control-prev" type="button" 
                        data-bs-target="#carruselPerfil" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>

                <button class="carousel-control-next" type="button" 
                        data-bs-target="#carruselPerfil" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>

            <p class="mt-4">
                Hola, soy <strong>Daniel Orellana</strong>, estudiante de la carrera de Tecnologías de la Información en la UTPL. 
                Me apasiona realizar actividades al aire libre las cuales combino con mi trabajo como analista de Software. 
                Te invito a que disfrutes este sitio creado para conocernos.
            </p>
        </section>

        <!-- Sección de hobbies -->
        <section id="hobbies" class="mb-5">
            <h2 class="text-center mb-3">Mis hobbies</h2>

            <ul class="list-group w-50 mx-auto">
                <li class="list-group-item text-center">Salir de trekking y acampar</li>
                <li class="list-group-item text-center">Leer sobre cardiología</li>
                <li class="list-group-item text-center">Escuchar música</li>
                <li class="list-group-item text-center">Practicar pintura</li>
            </ul>
        </section>

    </main>

    <footer class="text-center p-3 mt-4 bg-light">
        <p><?php echo date("Y"); ?> - Desarrollo Web APEB1</p>
    </footer>

    <!-- Bootstrap JS -->
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
        crossorigin="anonymous">
    </script>

</body>
</html>