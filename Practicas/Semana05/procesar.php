<?php
// =============================================================
//  procesar.php — Recibe, valida, GUARDA y consulta en MySQL
//  Semana 05
// =============================================================
//    - "consultar" (GET)  → SELECT en la tabla libros
//    - "registrar" (POST) → INSERT en la tabla libros
//
//  Uso CONSULTAS PREPARADAS: el SQL lleva signos ? y los datos
//  del usuario se envían aparte. Así un texto malicioso no
//  puede cambiar la instrucción SQL (inyección SQL).
// =============================================================

require "conexion.php";

$nombreBiblioteca = "Biblioteca Central Universitaria";
$tiposLibro = ["fisico" => "Físico", "virtual" => "Virtual"];

function limpiar($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

// Busca una carrera por id; regresa su nombre o null si no existe
function nombreCarrera(PDO $conexion, $id)
{
    $consulta = $conexion->prepare("SELECT nombre FROM carreras WHERE id = ?");
    $consulta->execute([$id]);
    $fila = $consulta->fetch();
    return $fila ? $fila["nombre"] : null;
}

$metodo    = $_SERVER["REQUEST_METHOD"];
$errores   = [];
$resultado = null;   // resumen de un registro (tabla de 2 columnas)
$encontrados = null; // lista de libros encontrados en la consulta
$titulo    = "";

// =============================================================
//  CASO 1 — CONSULTA (GET → SELECT)
// =============================================================
if ($metodo === "GET" && ($_GET["accion"] ?? "") === "consultar") {

    $titulo     = "Resultado de la consulta";
    $isbn       = str_replace(["-", " "], "", trim($_GET["isbn"] ?? ""));
    $carreraId  = $_GET["carrera"] ?? "";

    if ($isbn === "") {
        $errores[] = "Escribe el ISBN del libro que quieres consultar.";
    } elseif (!ctype_digit($isbn) || !in_array(strlen($isbn), [10, 13])) {
        $errores[] = "El ISBN debe tener 10 o 13 números (sin letras).";
    }

    if ($carreraId !== "" && (!ctype_digit($carreraId) || nombreCarrera($conexion, $carreraId) === null)) {
        $errores[] = "La carrera seleccionada no es válida.";
    }

    if (empty($errores)) {
        $sql = "SELECT l.id, l.titulo, l.autor, l.isbn, l.tipo, l.ejemplares, c.nombre AS carrera
                FROM libros l
                INNER JOIN carreras c ON c.id = l.carrera_id
                WHERE l.isbn = ?";
        $parametros = [$isbn];

        if ($carreraId !== "") {
            $sql .= " AND l.carrera_id = ?";
            $parametros[] = $carreraId;
        }

        $consulta = $conexion->prepare($sql);
        $consulta->execute($parametros);
        $encontrados = $consulta->fetchAll();
    }

// =============================================================
//  CASO 2 — REGISTRO (POST → validar → INSERT)
// =============================================================
} elseif ($metodo === "POST" && ($_POST["accion"] ?? "") === "registrar") {

    $titulo = "Registro de libro";

    $tituloLibro = trim($_POST["titulo"] ?? "");
    $autor       = trim($_POST["autor"] ?? "");
    $isbn        = str_replace(["-", " "], "", trim($_POST["isbn"] ?? ""));
    $ejemplares  = trim($_POST["ejemplares"] ?? "");
    $correo      = trim($_POST["correo"] ?? "");
    $carreraId   = $_POST["carrera"] ?? "";
    $tipo        = $_POST["tipo"] ?? "";
    $enlace      = trim($_POST["enlace"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");

    // ----- Validación del lado del SERVIDOR -----
    if ($tituloLibro === "") {
        $errores[] = "El título del libro es obligatorio.";
    } elseif (mb_strlen($tituloLibro) < 2 || mb_strlen($tituloLibro) > 150) {
        $errores[] = "El título debe tener entre 2 y 150 caracteres.";
    }

    if ($autor === "") {
        $errores[] = "Escribe el nombre del autor.";
    } elseif (mb_strlen($autor) > 100) {
        $errores[] = "El nombre del autor es demasiado largo (máximo 100 caracteres).";
    }

    if ($isbn === "") {
        $errores[] = "El ISBN es obligatorio.";
    } elseif (!ctype_digit($isbn) || !in_array(strlen($isbn), [10, 13])) {
        $errores[] = "El ISBN debe tener 10 o 13 números. Revisa que no tenga letras.";
    }

    if ($ejemplares === "") {
        $errores[] = "Indica cuántos ejemplares hay del libro.";
    } elseif (filter_var($ejemplares, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]) === false) {
        $errores[] = "El número de ejemplares debe ser un número entero entre 1 y 500.";
    }

    if ($correo === "") {
        $errores[] = "El correo de quien registra es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no tiene un formato válido. Ejemplo: nombre@universidad.edu.mx";
    }

    $carreraNombre = ctype_digit((string) $carreraId) ? nombreCarrera($conexion, $carreraId) : null;
    if ($carreraNombre === null) {
        $errores[] = "Selecciona la carrera a la que pertenece el libro.";
    }

    if (!array_key_exists($tipo, $tiposLibro)) {
        $errores[] = "Indica si el libro es físico o virtual.";
    }

    if ($tipo === "virtual") {
        if ($enlace === "") {
            $errores[] = "Un libro virtual necesita el enlace donde se consulta.";
        } elseif (!filter_var($enlace, FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $enlace)) {
            $errores[] = "El enlace no es válido. Debe empezar con http:// o https://";
        }
    } else {
        $enlace = null;   // un libro físico no guarda enlace
    }

    // ----- Regla de la base de datos: el ISBN no se repite -----
    if (empty($errores)) {
        $existe = $conexion->prepare("SELECT id FROM libros WHERE isbn = ?");
        $existe->execute([$isbn]);
        if ($existe->fetch()) {
            $errores[] = "Ya existe un libro con el ISBN $isbn en el catálogo.";
        }
    }

    // ----- INSERT con consulta preparada -----
    if (empty($errores)) {
        $sql = "INSERT INTO libros
                    (titulo, autor, isbn, ejemplares, correo_registro, carrera_id, tipo, enlace, descripcion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $insertar = $conexion->prepare($sql);
        $insertar->execute([
            $tituloLibro,
            $autor,
            $isbn,
            (int) $ejemplares,
            $correo,
            (int) $carreraId,
            $tipo,
            $enlace,
            $descripcion === "" ? null : $descripcion,
        ]);

        $nuevoId = $conexion->lastInsertId();   // id que generó AUTO_INCREMENT

        $resultado = [
            "ID asignado"  => $nuevoId,
            "Título"       => $tituloLibro,
            "Autor"        => $autor,
            "ISBN"         => $isbn,
            "Ejemplares"   => (int) $ejemplares,
            "Carrera"      => $carreraNombre,
            "Tipo"         => $tiposLibro[$tipo],
            "Enlace"       => $enlace ?? "No aplica (libro físico)",
            "Descripción"  => $descripcion === "" ? "Sin descripción" : $descripcion,
            "Registró"     => $correo,
        ];
    }

} else {
    $titulo    = "Solicitud no válida";
    $errores[] = "No se recibió información de ningún formulario. Regresa al inicio y usa uno de los formularios.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> — <?php echo $nombreBiblioteca; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="encabezado">
        <div class="encabezado__marca">
            <span class="encabezado__icono">📚</span>
            <div>
                <h1>Sistema de Biblioteca</h1>
                <p><?php echo $nombreBiblioteca; ?></p>
            </div>
        </div>
    </header>

    <nav class="menu">
        <a href="index.php" class="menu__enlace">Inicio</a>
        <a href="index.php#catalogo" class="menu__enlace">Biblioteca física</a>
        <a href="index.php#catalogo" class="menu__enlace">Biblioteca virtual</a>
        <a href="index.php#consultar" class="menu__enlace">Consultar</a>
        <a href="index.php#registrar" class="menu__enlace">Registro</a>
    </nav>

    <main class="contenedor">
        <section class="panel">
            <h2 class="panel__titulo"><?php echo $titulo; ?></h2>

            <?php if (!empty($errores)) { ?>

                <!-- Mensaje de ERROR -->
                <div class="mensaje mensaje--error">
                    <h3>⚠️ No se pudo procesar la información</h3>
                    <p>Corrige lo siguiente e inténtalo de nuevo:</p>
                    <ul>
                        <?php foreach ($errores as $error) { ?>
                            <li><?php echo $error; ?></li>
                        <?php } ?>
                    </ul>
                </div>

            <?php } elseif ($resultado !== null) { ?>

                <!-- Confirmación del REGISTRO (INSERT) -->
                <div class="mensaje mensaje--exito">
                    <h3>✔️ Libro guardado en la base de datos</h3>
                </div>

                <div class="tabla-contenedor">
                    <table class="tabla tabla--resumen">
                        <?php foreach ($resultado as $campo => $valor) { ?>
                            <tr>
                                <th><?php echo $campo; ?></th>
                                <td><?php echo limpiar($valor); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
                <p class="texto-ayuda">Regresa al inicio: el libro ya aparece en el catálogo.</p>

            <?php } else { ?>

                <!-- Resultado de la CONSULTA (SELECT) -->
                <?php if (empty($encontrados)) { ?>
                    <div class="mensaje mensaje--error">
                        <h3>No se encontró ningún libro con ese ISBN</h3>
                        <p>Revisa el número o prueba con "Todas las carreras".</p>
                    </div>
                <?php } else { ?>
                    <div class="mensaje mensaje--exito">
                        <h3>✔️ Se encontraron <?php echo count($encontrados); ?> libro(s)</h3>
                    </div>
                    <div class="tabla-contenedor">
                        <table class="tabla">
                            <thead>
                                <tr><th>ID</th><th>Título</th><th>Autor</th><th>ISBN</th><th>Carrera</th><th>Tipo</th><th>Ejemplares</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($encontrados as $libro) { ?>
                                    <tr>
                                        <td><?php echo $libro["id"]; ?></td>
                                        <td><?php echo limpiar($libro["titulo"]); ?></td>
                                        <td><?php echo limpiar($libro["autor"]); ?></td>
                                        <td><?php echo limpiar($libro["isbn"]); ?></td>
                                        <td><?php echo limpiar($libro["carrera"]); ?></td>
                                        <td><?php echo $tiposLibro[$libro["tipo"]]; ?></td>
                                        <td><?php echo $libro["tipo"] === "virtual" ? "En línea" : (int) $libro["ejemplares"]; ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>

            <?php } ?>

            <a href="index.php" class="boton boton--claro">⬅ Regresar al inicio</a>
        </section>
    </main>

    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 05</p>
    </footer>

</body>
</html>
