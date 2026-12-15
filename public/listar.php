<?php
// =============================================================
//  listar.php — READ: catálogo de libros
// =============================================================
require __DIR__ . "/../includes/proteger.php";   // exige sesión
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";
require __DIR__ . "/../includes/libros.php";

$libros  = listarLibros($conexion);
$mensaje = mensajeDeUrl();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo — <?= e(NOMBRE_SISTEMA) ?></title>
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
        <?php if ($mensaje) { ?>
            <div class="mensaje mensaje--<?= $mensaje[0] ?>"><?= e($mensaje[1]) ?></div>
        <?php } ?>

        <section class="panel">
            <div class="panel__cabecera">
                <h2 class="panel__titulo">Catálogo de libros</h2>
                <a href="crear.php" class="boton boton--chico">➕ Registrar libro</a>
            </div>

            <?php if (empty($libros)) { ?>
                <div class="mensaje mensaje--exito">
                    <h3>Todavía no hay libros en el catálogo</h3>
                    <p>Registra el primero con el botón "Registrar libro".</p>
                </div>
            <?php } else { ?>
                <p class="texto-ayuda">Libros activos: <strong><?= count($libros) ?></strong></p>

                <div class="tabla-contenedor">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>ISBN</th>
                                <th>Carrera</th>
                                <th>Tipo</th>
                                <th>Ejemplares</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($libros as $libro) { ?>
                                <tr>
                                    <td>
                                        <strong><?= e($libro["titulo"]) ?></strong><br>
                                        <small class="texto-suave"><?= e($libro["editorial"]) ?> · <?= e(substr($libro["fecha_publicacion"], 0, 4)) ?></small>
                                    </td>
                                    <td><?= e($libro["autor"]) ?></td>
                                    <td><?= e($libro["isbn"]) ?></td>
                                    <td><?= e($libro["carrera"]) ?></td>
                                    <td><span class="etiqueta etiqueta--<?= e($libro["tipo"]) ?>"><?= e(TIPOS_LIBRO[$libro["tipo"]]) ?></span></td>
                                    <td><?= $libro["tipo"] === "virtual" ? '<span class="etiqueta etiqueta--ok">En línea</span>' : (int) $libro["ejemplares"] ?></td>
                                    <td>
                                        <div class="acciones-tabla">
                                            <a href="editar.php?id=<?= (int) $libro["id"] ?>" class="boton boton--claro boton--chico">Editar</a>
                                            <!-- Eliminar usa POST (nunca un enlace GET que borre) -->
                                            <form action="eliminar.php" method="POST" class="form-eliminar" data-titulo="<?= e($libro["titulo"]) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $libro["id"] ?>">
                                                <button type="submit" class="boton boton--peligro boton--chico">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </section>
    </main>

    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
