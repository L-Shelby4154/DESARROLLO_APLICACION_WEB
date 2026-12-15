<?php
// =============================================================
//  procesar.php — Recibe, valida y responde
// =============================================================
//  Este archivo atiende los dos formularios de index.php:
//    - "consultar" llega por GET  → se lee con $_GET
//    - "registrar" llega por POST → se lee con $_POST
// =============================================================

require "datos.php";

// Función corta para mostrar texto del usuario de forma segura.
// Convierte caracteres como < y > para que el navegador los
// muestre como texto y no los interprete como HTML.
function limpiar($texto)
{
    return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}

// ¿Con qué método llegó la solicitud? (GET o POST)
$metodo = $_SERVER["REQUEST_METHOD"];

$errores   = [];      // aquí se juntan los mensajes de error
$resultado = null;    // aquí se guarda lo que se va a mostrar si todo sale bien
$titulo    = "";      // título de la página de respuesta

// =============================================================
//  CASO 1 — CONSULTA POR GET
// =============================================================
if ($metodo === "GET" && ($_GET["accion"] ?? "") === "consultar") {

    $titulo = "Resultado de la consulta";

    // Recibir datos. "?? ''" pone texto vacío si el campo no llegó.
    $isbn    = trim($_GET["isbn"] ?? "");
    $carrera = $_GET["carrera"] ?? "";

    // Quitar guiones y espacios del ISBN
    $isbnLimpio = str_replace(["-", " "], "", $isbn);

    // Validaciones
    if ($isbnLimpio === "") {
        $errores[] = "Escribe el ISBN del libro que quieres consultar.";
    } elseif (!ctype_digit($isbnLimpio) || !in_array(strlen($isbnLimpio), [10, 13])) {
        $errores[] = "El ISBN debe tener 10 o 13 números (sin letras).";
    }

    if ($carrera !== "" && !array_key_exists($carrera, $carreras)) {
        $errores[] = "La carrera seleccionada no es válida.";
    }

    if (empty($errores)) {
        $resultado = [
            "ISBN buscado"   => $isbnLimpio,
            "Carrera"        => $carrera === "" ? "Todas" : $carreras[$carrera],
            "Método HTTP"    => "GET (los datos van en la URL)",
        ];
    }

// =============================================================
//  CASO 2 — REGISTRO POR POST
// =============================================================
} elseif ($metodo === "POST" && ($_POST["accion"] ?? "") === "registrar") {

    $titulo = "Registro de libro";

    // ----- Recibir datos -----
    $tituloLibro = trim($_POST["titulo"] ?? "");
    $autor       = trim($_POST["autor"] ?? "");
    $isbn        = str_replace(["-", " "], "", trim($_POST["isbn"] ?? ""));
    $ejemplares  = trim($_POST["ejemplares"] ?? "");
    $correo      = trim($_POST["correo"] ?? "");
    $carrera     = $_POST["carrera"] ?? "";
    $tipo        = $_POST["tipo"] ?? "";
    $enlace      = trim($_POST["enlace"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");

    // ----- Validaciones -----

    // Título: obligatorio y con un mínimo de caracteres
    if ($tituloLibro === "") {
        $errores[] = "El título del libro es obligatorio.";
    } elseif (mb_strlen($tituloLibro) < 2) {
        $errores[] = "El título es demasiado corto (mínimo 2 caracteres).";
    }

    // Autor: obligatorio
    if ($autor === "") {
        $errores[] = "Escribe el nombre del autor.";
    }

    // ISBN: obligatorio, solo números, 10 o 13 dígitos
    if ($isbn === "") {
        $errores[] = "El ISBN es obligatorio.";
    } elseif (!ctype_digit($isbn) || !in_array(strlen($isbn), [10, 13])) {
        $errores[] = "El ISBN debe tener 10 o 13 números. Revisa que no tenga letras.";
    }

    // Ejemplares: obligatorio, número entero entre 1 y 500
    if ($ejemplares === "") {
        $errores[] = "Indica cuántos ejemplares hay del libro.";
    } elseif (filter_var($ejemplares, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]) === false) {
        $errores[] = "El número de ejemplares debe ser un número entero entre 1 y 500.";
    }

    // Correo: obligatorio y con formato válido
    if ($correo === "") {
        $errores[] = "El correo de quien registra es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no tiene un formato válido. Ejemplo: nombre@universidad.edu.mx";
    }

    // Carrera: debe ser una de las 8 de la lista
    if (!array_key_exists($carrera, $carreras)) {
        $errores[] = "Selecciona la carrera a la que pertenece el libro.";
    }

    // Tipo: físico o virtual
    if (!array_key_exists($tipo, $tiposLibro)) {
        $errores[] = "Indica si el libro es físico o virtual.";
    }

    // Regla del proyecto: si es virtual, necesita enlace válido
    if ($tipo === "virtual") {
        if ($enlace === "") {
            $errores[] = "Un libro virtual necesita el enlace donde se consulta.";
        } elseif (!filter_var($enlace, FILTER_VALIDATE_URL)) {
            $errores[] = "El enlace no es válido. Debe empezar con http:// o https://";
        }
    }

    // ----- Si no hubo errores, se arma el resumen -----
    if (empty($errores)) {
        $resultado = [
            "Título"      => $tituloLibro,
            "Autor"       => $autor,
            "ISBN"        => $isbn,
            "Ejemplares"  => (int) $ejemplares,
            "Carrera"     => $carreras[$carrera],
            "Tipo"        => $tiposLibro[$tipo],
            "Enlace"      => $tipo === "virtual" ? $enlace : "No aplica (libro físico)",
            "Descripción" => $descripcion === "" ? "Sin descripción" : $descripcion,
            "Registró"    => $correo,
            "Método HTTP" => "POST (los datos van en el cuerpo de la solicitud)",
        ];
    }

// =============================================================
//  CASO 3 — Alguien abrió procesar.php directamente
// =============================================================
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

            <?php } else { ?>

                <!-- Mensaje de CONFIRMACIÓN -->
                <div class="mensaje mensaje--exito">
                    <h3>✔️ Información recibida correctamente</h3>
                </div>

                <div class="tabla-contenedor">
                    <table class="tabla tabla--resumen">
                        <?php foreach ($resultado as $campo => $valor) { ?>
                            <tr>
                                <th><?php echo $campo; ?></th>
                                <td><?php echo limpiar((string) $valor); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
                <p class="texto-ayuda">Todavía no se guarda en la base de datos; eso llega en la Semana 05.</p>

            <?php } ?>

            <a href="index.php" class="boton boton--claro">⬅ Regresar al inicio</a>
        </section>
    </main>

    <footer class="pie">
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 03</p>
    </footer>

</body>
</html>
