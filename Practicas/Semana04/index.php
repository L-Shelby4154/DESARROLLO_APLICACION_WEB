<?php
// =============================================================
//  Sistema de Biblioteca Universitaria — Semana 04
//  JavaScript: la página responde al usuario
// =============================================================
//  Continúa la Semana 03. Lo nuevo está en script.js:
//  validación antes de enviar, mensajes dinámicos, mostrar u
//  ocultar el campo de enlace, contador de caracteres y un
//  buscador rápido en la tabla del catálogo.
//  PHP sigue validando en procesar.php (nunca se confía solo
//  en JavaScript).
// =============================================================

require "datos.php";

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
    <title><?php echo $nombreBiblioteca; ?></title>
    <!-- Hoja de estilos EXTERNA: toda la presentación vive en estilos.css -->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <!-- ===== ENCABEZADO ===== -->
    <header class="encabezado">
        <div class="encabezado__marca">
            <span class="encabezado__icono">📚</span>
            <div>
                <h1>Sistema de Biblioteca</h1>
                <p><?php echo $nombreBiblioteca; ?></p>
            </div>
        </div>
    </header>

    <!-- ===== MENÚ (Flexbox) ===== -->
    <nav class="menu">
        <a href="index.php" class="menu__enlace menu__enlace--activo">Inicio</a>
        <a href="#catalogo" class="menu__enlace">Biblioteca física</a>
        <a href="#catalogo" class="menu__enlace">Biblioteca virtual</a>
        <a href="#consultar" class="menu__enlace">Consultar</a>
        <a href="#registrar" class="menu__enlace">Registro</a>
    </nav>

    <!-- ===== CONTENIDO ===== -->
    <main class="contenedor">

        <!-- Tarjetas de resumen (Flexbox) -->
        <section class="tarjetas">
            <article class="tarjeta">
                <p class="tarjeta__numero"><?php echo $totalLibros; ?></p>
                <p class="tarjeta__texto">Libros en total</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?php echo $librosFisicos; ?></p>
                <p class="tarjeta__texto">Libros físicos</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?php echo $librosVirtuales; ?></p>
                <p class="tarjeta__texto">Libros virtuales</p>
            </article>
            <article class="tarjeta tarjeta--destacada">
                <p class="tarjeta__numero"><?php echo $librosDisponibles; ?></p>
                <p class="tarjeta__texto">Físicos disponibles hoy</p>
            </article>
        </section>

        <!-- Tabla de libros -->
        <section class="panel" id="catalogo">
            <div class="panel__cabecera">
                <h2 class="panel__titulo">Catálogo de ejemplo</h2>
                <button type="button" id="btnAyuda" class="boton boton--claro boton--chico">Mostrar ayuda</button>
            </div>

            <!-- Sección que se muestra / oculta con JavaScript -->
            <div id="ayuda" class="ayuda oculto">
                <p><strong>¿Cómo leer el catálogo?</strong></p>
                <ul>
                    <li><strong>Físico:</strong> el libro está en los estantes y se presta con el checador.</li>
                    <li><strong>Virtual:</strong> se consulta en línea desde el enlace.</li>
                    <li><strong>Prestado:</strong> por ahora no hay ejemplares disponibles.</li>
                </ul>
            </div>

            <!-- Buscador rápido: filtra las filas sin recargar la página -->
            <div class="campo buscador">
                <label for="filtroCatalogo">Buscar en el catálogo</label>
                <input type="search" id="filtroCatalogo" placeholder="Escribe un título, autor, ISBN o carrera...">
            </div>
            <p id="sinResultados" class="texto-ayuda oculto">No hay libros que coincidan con tu búsqueda.</p>

            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>ISBN</th>
                            <th>Carrera</th>
                            <th>Tipo</th>
                            <th>Disponibilidad</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoCatalogo">
                        <?php foreach ($librosEjemplo as $libro) { ?>
                            <tr>
                                <td><?php echo $libro["titulo"]; ?></td>
                                <td><?php echo $libro["autor"]; ?></td>
                                <td><?php echo $libro["isbn"]; ?></td>
                                <td><?php echo $carreras[$libro["carrera"]]; ?></td>
                                <td>
                                    <span class="etiqueta etiqueta--<?php echo $libro["tipo"]; ?>">
                                        <?php echo $tiposLibro[$libro["tipo"]]; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($libro["tipo"] === "virtual") { ?>
                                        <span class="etiqueta etiqueta--ok">En línea</span>
                                    <?php } elseif ($libro["disponibles"] > 0) { ?>
                                        <span class="etiqueta etiqueta--ok"><?php echo $libro["disponibles"]; ?> disponibles</span>
                                    <?php } else { ?>
                                        <span class="etiqueta etiqueta--agotado">Prestado</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Dos columnas: consulta y registro (Flexbox) -->
        <div class="columnas">

            <!-- FORMULARIO 1 — CONSULTA (GET) -->
            <section class="panel columnas__angosta" id="consultar">
                <h2 class="panel__titulo">🔎 Consultar libro</h2>
                <form action="procesar.php" method="GET" class="formulario" novalidate>
                    <input type="hidden" name="accion" value="consultar">

                    <div class="campo">
                        <label for="isbn_busqueda">ISBN</label>
                        <input type="text" id="isbn_busqueda" name="isbn" placeholder="Ej. 9786075228600">
                    </div>

                    <div class="campo">
                        <label for="carrera_busqueda">Carrera</label>
                        <select id="carrera_busqueda" name="carrera">
                            <option value="">Todas las carreras</option>
                            <?php foreach ($carreras as $clave => $nombre) { ?>
                                <option value="<?php echo $clave; ?>"><?php echo $nombre; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <button type="submit" class="boton boton--secundario">Consultar</button>
                </form>
            </section>

            <!-- FORMULARIO 2 — REGISTRO (POST) -->
            <section class="panel columnas__ancha" id="registrar">
                <h2 class="panel__titulo">➕ Registrar libro</h2>
                <p class="panel__nota">Los campos con <span class="obligatorio">*</span> son obligatorios.</p>

                <!-- Aquí JavaScript escribe los mensajes de error o de éxito -->
                <div id="mensaje" class="oculto" role="alert"></div>

                <form action="procesar.php" method="POST" class="formulario" id="formRegistro" novalidate>
                    <input type="hidden" name="accion" value="registrar">

                    <div class="fila">
                        <div class="campo">
                            <label for="titulo">Título del libro <span class="obligatorio">*</span></label>
                            <input type="text" id="titulo" name="titulo" maxlength="150">
                        </div>
                        <div class="campo">
                            <label for="autor">Autor <span class="obligatorio">*</span></label>
                            <input type="text" id="autor" name="autor" maxlength="100">
                        </div>
                    </div>

                    <div class="fila">
                        <div class="campo">
                            <label for="isbn">ISBN (10 o 13 dígitos) <span class="obligatorio">*</span></label>
                            <input type="text" id="isbn" name="isbn" maxlength="17">
                        </div>
                        <div class="campo">
                            <label for="ejemplares">Ejemplares <span class="obligatorio">*</span></label>
                            <input type="number" id="ejemplares" name="ejemplares" min="1" max="500">
                        </div>
                    </div>

                    <div class="fila">
                        <div class="campo">
                            <label for="correo">Correo de quien registra <span class="obligatorio">*</span></label>
                            <input type="email" id="correo" name="correo" placeholder="bibliotecario@universidad.edu.mx">
                        </div>
                        <div class="campo">
                            <label for="carrera">Carrera <span class="obligatorio">*</span></label>
                            <select id="carrera" name="carrera">
                                <option value="">Selecciona una carrera</option>
                                <?php foreach ($carreras as $clave => $nombre) { ?>
                                    <option value="<?php echo $clave; ?>"><?php echo $nombre; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <fieldset class="campo campo--opciones">
                        <legend>Tipo de libro <span class="obligatorio">*</span></legend>
                        <?php foreach ($tiposLibro as $clave => $nombre) { ?>
                            <label class="opcion">
                                <input type="radio" name="tipo" value="<?php echo $clave; ?>">
                                <?php echo $nombre; ?>
                            </label>
                        <?php } ?>
                    </fieldset>

                    <!-- Se muestra solo cuando el tipo es "Virtual" (script.js) -->
                    <div class="campo oculto" id="campoEnlace">
                        <label for="enlace">Enlace del libro <span class="obligatorio">*</span></label>
                        <input type="url" id="enlace" name="enlace" placeholder="https://...">
                    </div>

                    <div class="campo">
                        <label for="descripcion">Descripción breve</label>
                        <textarea id="descripcion" name="descripcion" rows="3" maxlength="500"></textarea>
                        <small class="contador"><span id="contador">0</span> / 500 caracteres</small>
                    </div>

                    <div class="acciones">
                        <button type="reset" class="boton boton--claro">Limpiar</button>
                        <button type="submit" class="boton">Registrar libro</button>
                    </div>
                </form>
            </section>

        </div>
    </main>

    <!-- ===== PIE DE PÁGINA ===== -->
    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 04</p>
    </footer>

    <!-- JavaScript al final del body: así el HTML ya existe cuando el script lo busca -->
    <script src="script.js"></script>

</body>
</html>
