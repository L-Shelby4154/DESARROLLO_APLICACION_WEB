<?php
// =============================================================
//  crear.php — CREATE: registrar un libro nuevo
// =============================================================
//  GET  → muestra el formulario vacío
//  POST → valida; si hay errores vuelve a mostrar el formulario
//         con lo que el usuario ya había escrito; si todo está
//         bien guarda y regresa al catálogo.
// =============================================================
require __DIR__ . "/../includes/proteger.php";   // exige sesión
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";
require __DIR__ . "/../includes/libros.php";

$carreras = obtenerCarreras($conexion);
$errores  = [];
$d = [
    "tipo" => "", "titulo" => "", "autor" => "", "isbn" => "", "editorial" => "",
    "fecha_publicacion" => "", "descripcion" => "", "carrera_id" => "",
    "enlace" => "", "ejemplares" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$d, $errores] = validarLibro($conexion, $_POST);

    if (empty($errores)) {
        crearLibro($conexion, $d);
        redirigir("listar.php?msg=creado");
    }
}

$accion     = "crear.php";
$textoBoton = "Guardar libro";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar libro — <?= e(NOMBRE_SISTEMA) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- INICIO ENCABEZADO -->
    <header class="encabezado">
        <div class="encabezado__marca">
            <span class="encabezado__icono">📚</span>
            <div>
                <h1><?= e(NOMBRE_SISTEMA) ?></h1>
                <p><?= e(NOMBRE_BIBLIOTECA) ?></p>
            </div>
        </div>
        <div class="encabezado__usuario">
            <span>👤 <?= e($_SESSION["nombre"]) ?></span>
            <a href="logout.php" class="boton boton--claro boton--chico boton--en-oscuro">Cerrar sesión</a>
        </div>
    </header>
    <nav class="menu">
        <a href="panel.php" class="menu__enlace">Panel</a>
        <a href="listar.php" class="menu__enlace">Catálogo</a>
        <a href="crear.php" class="menu__enlace">Registrar libro</a>
    </nav>
    <!-- FIN ENCABEZADO -->

    <main class="contenedor contenedor--angosto">
        <section class="panel">
            <h2 class="panel__titulo">➕ Registrar libro</h2>
            <p class="panel__nota">Todos los campos con <span class="obligatorio">*</span> son obligatorios.</p>

            <?php if (!empty($errores)) { ?>
                <div class="mensaje mensaje--error">
                    <h3>⚠️ No se pudo guardar</h3>
                    <p>Revisa los campos marcados en rojo.</p>
                </div>
            <?php } ?>

            <?php require __DIR__ . "/../includes/form_libro.php"; ?>
        </section>
    </main>

    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
