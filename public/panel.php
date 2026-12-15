<?php
// =============================================================
//  panel.php — Página principal después de iniciar sesión
// =============================================================
require __DIR__ . "/../includes/proteger.php";   // exige sesión
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";

// Resumen del catálogo calculado por MySQL
$resumen = $conexion->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(tipo = 'fisico'), 0)  AS fisicos,
            COALESCE(SUM(tipo = 'virtual'), 0) AS virtuales,
            COALESCE(SUM(CASE WHEN tipo = 'fisico' THEN ejemplares ELSE 0 END), 0) AS ejemplares
     FROM libros
     WHERE activo = 1"
)->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel — <?= e(NOMBRE_SISTEMA) ?></title>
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

    <main class="contenedor">
        <section class="bienvenida">
            <h2>Hola, <?= e($_SESSION["nombre"]) ?> 👋</h2>
            <p>Este es el resumen de la biblioteca.</p>
        </section>

        <section class="tarjetas">
            <article class="tarjeta">
                <p class="tarjeta__numero"><?= (int) $resumen["total"] ?></p>
                <p class="tarjeta__texto">Títulos en el catálogo</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?= (int) $resumen["fisicos"] ?></p>
                <p class="tarjeta__texto">Títulos físicos</p>
            </article>
            <article class="tarjeta">
                <p class="tarjeta__numero"><?= (int) $resumen["virtuales"] ?></p>
                <p class="tarjeta__texto">Títulos virtuales</p>
            </article>
            <article class="tarjeta tarjeta--destacada">
                <p class="tarjeta__numero"><?= (int) $resumen["ejemplares"] ?></p>
                <p class="tarjeta__texto">Ejemplares físicos</p>
            </article>
        </section>

        <section class="accesos">
            <a href="listar.php" class="acceso">
                <span class="acceso__icono">📖</span>
                <strong>Catálogo</strong>
                <span>Consultar, editar o dar de baja libros</span>
            </a>
            <a href="crear.php" class="acceso">
                <span class="acceso__icono">➕</span>
                <strong>Registrar libro</strong>
                <span>Agregar un libro físico o virtual</span>
            </a>
        </section>
    </main>

    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
