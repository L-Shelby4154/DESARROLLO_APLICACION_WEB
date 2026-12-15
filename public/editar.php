<?php
// =============================================================
//  editar.php — UPDATE: modificar un libro existente
// =============================================================
//  GET  ?id=5 → carga los datos actuales en el formulario
//  POST       → valida y guarda los cambios de ESE libro
// =============================================================
require __DIR__ . "/../includes/proteger.php";   // exige sesión
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";
require __DIR__ . "/../includes/libros.php";

// El id debe ser un número entero positivo
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if (!$id) {
    redirigir("listar.php?msg=invalido");
}

$libro = buscarLibro($conexion, $id);
if (!$libro) {
    redirigir("listar.php?msg=no_existe");
}

$carreras = obtenerCarreras($conexion);
$errores  = [];
$d        = $libro;   // al abrir, el formulario muestra los valores actuales

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$d, $errores] = validarLibro($conexion, $_POST, $id);

    if (empty($errores)) {
        actualizarLibro($conexion, $id, $d);
        redirigir("listar.php?msg=actualizado");
    }
}

$accion     = "editar.php?id=" . $id;
$textoBoton = "Guardar cambios";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar libro — <?= e(NOMBRE_SISTEMA) ?></title>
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
            <h2 class="panel__titulo">✏️ Editar libro</h2>
            <p class="panel__nota">Estás editando: <strong><?= e($libro["titulo"]) ?></strong> (ID <?= (int) $id ?>)</p>

            <?php if (!empty($errores)) { ?>
                <div class="mensaje mensaje--error">
                    <h3>⚠️ No se guardaron los cambios</h3>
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
