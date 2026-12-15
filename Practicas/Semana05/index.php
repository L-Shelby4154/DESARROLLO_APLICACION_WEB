<?php
// =============================================================
//  Sistema de Biblioteca Universitaria — Semana 05
//  PHP + MySQL: la aplicación empieza a guardar información
// =============================================================
//  Continúa la Semana 04. Lo nuevo:
//   - Los números del resumen se calculan con datos REALES
//     de la base de datos (SELECT COUNT / SUM).
//   - La tabla del catálogo muestra los libros guardados.
//   - Las carreras del formulario vienen de la tabla carreras.
// =============================================================

require "conexion.php";

$nombreBiblioteca = "Biblioteca Central Universitaria";
$tiposLibro = ["fisico" => "Físico", "virtual" => "Virtual"];

// ----- Carreras (para los <select>) -----
$carreras = $conexion->query("SELECT id, nombre FROM carreras ORDER BY nombre")->fetchAll();

// ----- Resumen calculado por MySQL -----
$resumen = $conexion->query(
    "SELECT
        COUNT(*)                                        AS total,
        COALESCE(SUM(tipo = 'fisico'), 0)               AS fisicos,
        COALESCE(SUM(tipo = 'virtual'), 0)              AS virtuales,
        COALESCE(SUM(CASE WHEN tipo = 'fisico' THEN ejemplares ELSE 0 END), 0) AS ejemplares
     FROM libros"
)->fetch();

// ----- Libros del catálogo (con el nombre de su carrera) -----
$libros = $conexion->query(
    "SELECT l.id, l.titulo, l.autor, l.isbn, l.ejemplares, l.tipo, c.nombre AS carrera
     FROM libros l
     INNER JOIN carreras c ON c.id = l.carrera_id
     ORDER BY l.id DESC"
)->fetchAll();

// Desafío de la semana: el último libro registrado
$ultimoLibro = $libros[0] ?? null;

// Función para mostrar texto de la base de datos de forma segura
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}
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
                <p class="tarjeta__numero"><?php echo $resumen["total"]; ?></p>
                <p class="tarjeta__texto">Títulos registrados</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?php echo $resumen["fisicos"]; ?></p>
                <p class="tarjeta__texto">Títulos físicos</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?php echo $resumen["virtuales"]; ?></p>
                <p class="tarjeta__texto">Títulos virtuales</p>
            </article>
            <article class="tarjeta tarjeta--destacada">
                <p class="tarjeta__numero"><?php echo $resumen["ejemplares"]; ?></p>
                <p class="tarjeta__texto">Ejemplares físicos</p>
            </article>
        </section>

        <!-- Tabla de libros -->
        <section class="panel" id="catalogo">
            <div class="panel__cabecera">
                <h2 class="panel__titulo">Catálogo (desde MySQL)</h2>
                <button type="button" id="btnAyuda" class="boton boton--claro boton--chico">Mostrar ayuda</button>
            </div>

            <!-- Sección que se muestra / oculta con JavaScript -->
            <div id="ayuda" class="ayuda oculto">
                <p><strong>¿Cómo leer el catálogo?</strong></p>
                <ul>
                    <li><strong>Físico:</strong> el libro está en los estantes y se presta con el checador.</li>
                    <li><strong>Virtual:</strong> se consulta en línea desde el enlace.</li>
                    <li><strong>Ejemplares:</strong> cuántas copias físicas tiene la biblioteca.</li>
                </ul>
            </div>

            <!-- Buscador rápido: filtra las filas sin recargar la página -->
            <div class="campo buscador">
                <label for="filtroCatalogo">Buscar en el catálogo</label>
                <input type="search" id="filtroCatalogo" placeholder="Escribe un título, autor, ISBN o carrera...">
            </div>
            <p id="sinResultados" class="texto-ayuda oculto">No hay libros que coincidan con tu búsqueda.</p>

            <?php if ($ultimoLibro) { ?>
                <p class="texto-ayuda">
                    Hay <strong><?php echo count($libros); ?></strong> libros registrados.
                    El último fue <strong><?php echo e($ultimoLibro["titulo"]); ?></strong>.
                </p>
            <?php } ?>

            <?php if (empty($libros)) { ?>
                <!-- Mensaje cuando la tabla está vacía -->
                <div class="mensaje mensaje--exito">
                    <h3>Todavía no hay libros registrados</h3>
                    <p>Usa el formulario "Registrar libro" para agregar el primero.</p>
                </div>
            <?php } else { ?>
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>ISBN</th>
                            <th>Carrera</th>
                            <th>Tipo</th>
                            <th>Ejemplares</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoCatalogo">
                        <?php foreach ($libros as $libro) { ?>
                            <tr>
                                <td><?php echo $libro["id"]; ?></td>
                                <td><?php echo e($libro["titulo"]); ?></td>
                                <td><?php echo e($libro["autor"]); ?></td>
                                <td><?php echo e($libro["isbn"]); ?></td>
                                <td><?php echo e($libro["carrera"]); ?></td>
                                <td>
                                    <span class="etiqueta etiqueta--<?php echo e($libro["tipo"]); ?>">
                                        <?php echo $tiposLibro[$libro["tipo"]]; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($libro["tipo"] === "virtual") { ?>
                                        <span class="etiqueta etiqueta--ok">En línea</span>
                                    <?php } else { ?>
                                        <?php echo (int) $libro["ejemplares"]; ?>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } ?>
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
                            <?php foreach ($carreras as $carrera) { ?>
                                <option value="<?php echo $carrera["id"]; ?>"><?php echo e($carrera["nombre"]); ?></option>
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
                                <?php foreach ($carreras as $carrera) { ?>
                                    <option value="<?php echo $carrera["id"]; ?>"><?php echo e($carrera["nombre"]); ?></option>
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
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 05</p>
    </footer>

    <!-- JavaScript al final del body: así el HTML ya existe cuando el script lo busca -->
    <script src="script.js"></script>

</body>
</html>
