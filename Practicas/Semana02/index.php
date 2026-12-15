<?php
// =============================================================
//  Sistema de Biblioteca Universitaria — Semana 02
//  Formularios: el usuario empieza a enviar información
// =============================================================
//  Continúa la Semana 01: se conserva el resumen del catálogo
//  y se agregan dos formularios:
//    1) Consultar un libro  → método GET
//    2) Registrar un libro  → método POST
// =============================================================

require "datos.php";   // carga $nombreBiblioteca, $carreras y $tiposLibro

// ----- Resumen que viene de la Semana 01 -----
$librosFisicos     = 120;
$librosVirtuales   = 45;
$librosPrestados   = 18;
$totalLibros       = $librosFisicos + $librosVirtuales;
$librosDisponibles = $librosFisicos - $librosPrestados;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombreBiblioteca; ?> — Semana 02</title>
</head>
<body>

    <header>
        <h1>📚 Sistema de Biblioteca Universitaria</h1>
        <p><?php echo $nombreBiblioteca; ?></p>
    </header>

    <hr>

    <!-- ===== Resumen (viene de la Semana 01) ===== -->
    <section>
        <h2>Resumen del catálogo</h2>
        <p>
            Total de libros: <strong><?php echo $totalLibros; ?></strong>
            (<?php echo $librosFisicos; ?> físicos y <?php echo $librosVirtuales; ?> virtuales) ·
            Físicos disponibles: <strong><?php echo $librosDisponibles; ?></strong>
        </p>
    </section>

    <hr>

    <!-- =========================================================
         FORMULARIO 1 — CONSULTA (método GET)
         GET se usa para BUSCAR o CONSULTAR: los datos viajan en
         la URL, así que la búsqueda se puede guardar o compartir.
         ========================================================= -->
    <section>
        <h2>🔎 Consultar libro</h2>
        <p>Busca un libro por su ISBN dentro de una carrera.</p>

        <form action="procesar.php" method="GET" novalidate>
            <input type="hidden" name="accion" value="consultar">

            <p>
                <label for="isbn_busqueda">ISBN:</label><br>
                <input type="text" id="isbn_busqueda" name="isbn" placeholder="Ej. 9786071512123">
            </p>

            <p>
                <label for="carrera_busqueda">Carrera:</label><br>
                <select id="carrera_busqueda" name="carrera">
                    <option value="">-- Todas --</option>
                    <?php foreach ($carreras as $clave => $nombre) { ?>
                        <option value="<?php echo $clave; ?>"><?php echo $nombre; ?></option>
                    <?php } ?>
                </select>
            </p>

            <button type="submit">Consultar</button>
        </form>
    </section>

    <hr>

    <!-- =========================================================
         FORMULARIO 2 — REGISTRO (método POST)
         POST se usa para ENVIAR o GUARDAR información: los datos
         viajan dentro del cuerpo de la solicitud, no en la URL.

         "novalidate" desactiva la validación automática del
         navegador para que se puedan ver las validaciones de PHP.
         (En la Semana 04 se agrega validación con JavaScript.)
         ========================================================= -->
    <section>
        <h2>➕ Registrar libro</h2>
        <p>Los campos con * son obligatorios.</p>

        <form action="procesar.php" method="POST" novalidate>
            <input type="hidden" name="accion" value="registrar">

            <p>
                <label for="titulo">Título del libro *</label><br>
                <input type="text" id="titulo" name="titulo" maxlength="150">
            </p>

            <p>
                <label for="autor">Autor *</label><br>
                <input type="text" id="autor" name="autor" maxlength="100">
            </p>

            <p>
                <label for="isbn">ISBN * (10 o 13 dígitos)</label><br>
                <input type="text" id="isbn" name="isbn" maxlength="17">
            </p>

            <p>
                <label for="ejemplares">Número de ejemplares *</label><br>
                <input type="number" id="ejemplares" name="ejemplares" min="1" max="500">
            </p>

            <p>
                <label for="correo">Correo de quien registra *</label><br>
                <input type="email" id="correo" name="correo" placeholder="bibliotecario@universidad.edu.mx">
            </p>

            <p>
                <label for="carrera">Carrera *</label><br>
                <select id="carrera" name="carrera">
                    <option value="">-- Selecciona una carrera --</option>
                    <?php foreach ($carreras as $clave => $nombre) { ?>
                        <option value="<?php echo $clave; ?>"><?php echo $nombre; ?></option>
                    <?php } ?>
                </select>
            </p>

            <p>
                Tipo de libro *<br>
                <?php foreach ($tiposLibro as $clave => $nombre) { ?>
                    <label>
                        <input type="radio" name="tipo" value="<?php echo $clave; ?>">
                        <?php echo $nombre; ?>
                    </label>
                <?php } ?>
            </p>

            <p>
                <label for="enlace">Enlace del libro (solo si es virtual)</label><br>
                <input type="url" id="enlace" name="enlace" placeholder="https://...">
            </p>

            <p>
                <label for="descripcion">Descripción breve</label><br>
                <textarea id="descripcion" name="descripcion" rows="3" cols="40" maxlength="500"></textarea>
            </p>

            <button type="submit">Registrar libro</button>
        </form>
    </section>

    <hr>

    <footer>
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 02</p>
    </footer>

</body>
</html>
