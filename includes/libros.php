<?php
// =============================================================
//  includes/libros.php — Funciones del módulo de libros
// =============================================================
//  Aquí están las operaciones del CRUD para no repetirlas en
//  crear.php, editar.php y eliminar.php.
//  Todas usan CONSULTAS PREPARADAS.
// =============================================================

// ---------- READ: todos los libros activos ----------
function listarLibros(PDO $conexion): array
{
    $sql = "SELECT l.id, l.tipo, l.titulo, l.autor, l.isbn, l.editorial,
                   l.fecha_publicacion, l.ejemplares, l.enlace, c.nombre AS carrera
            FROM libros l
            INNER JOIN carreras c ON c.id = l.carrera_id
            WHERE l.activo = 1
            ORDER BY l.titulo";
    return $conexion->query($sql)->fetchAll();
}

// ---------- READ: un libro por su id ----------
function buscarLibro(PDO $conexion, int $id): ?array
{
    $consulta = $conexion->prepare("SELECT * FROM libros WHERE id = ? AND activo = 1");
    $consulta->execute([$id]);
    $libro = $consulta->fetch();
    return $libro ?: null;
}

// ---------- CREATE ----------
function crearLibro(PDO $conexion, array $d): int
{
    $sql = "INSERT INTO libros
                (tipo, titulo, autor, isbn, editorial, fecha_publicacion,
                 descripcion, carrera_id, enlace, ejemplares)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        $d["tipo"], $d["titulo"], $d["autor"], $d["isbn"], $d["editorial"],
        $d["fecha_publicacion"], $d["descripcion"], $d["carrera_id"],
        $d["enlace"], $d["ejemplares"],
    ]);
    return (int) $conexion->lastInsertId();
}

// ---------- UPDATE ----------
function actualizarLibro(PDO $conexion, int $id, array $d): void
{
    // El WHERE id = ? asegura que solo se modifique ESE libro
    $sql = "UPDATE libros SET
                tipo = ?, titulo = ?, autor = ?, isbn = ?, editorial = ?,
                fecha_publicacion = ?, descripcion = ?, carrera_id = ?,
                enlace = ?, ejemplares = ?
            WHERE id = ? AND activo = 1";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        $d["tipo"], $d["titulo"], $d["autor"], $d["isbn"], $d["editorial"],
        $d["fecha_publicacion"], $d["descripcion"], $d["carrera_id"],
        $d["enlace"], $d["ejemplares"], $id,
    ]);
}

// ---------- DELETE (baja lógica) ----------
function darDeBajaLibro(PDO $conexion, int $id): bool
{
    $consulta = $conexion->prepare("UPDATE libros SET activo = 0 WHERE id = ? AND activo = 1");
    $consulta->execute([$id]);
    return $consulta->rowCount() === 1;   // true si sí se dio de baja
}

// -------------------------------------------------------------
//  Validación en el SERVIDOR
//  Recibe lo que llegó del formulario y regresa:
//    [datos limpios, lista de errores]
//  $idActual sirve al editar, para no marcar como repetido
//  el ISBN del mismo libro.
// -------------------------------------------------------------
function validarLibro(PDO $conexion, array $entrada, ?int $idActual = null): array
{
    $errores = [];

    $d = [
        "tipo"              => $entrada["tipo"] ?? "",
        "titulo"            => trim($entrada["titulo"] ?? ""),
        "autor"             => trim($entrada["autor"] ?? ""),
        "isbn"              => str_replace(["-", " "], "", trim($entrada["isbn"] ?? "")),
        "editorial"         => trim($entrada["editorial"] ?? ""),
        "fecha_publicacion" => trim($entrada["fecha_publicacion"] ?? ""),
        "descripcion"       => trim($entrada["descripcion"] ?? ""),
        "carrera_id"        => $entrada["carrera_id"] ?? "",
        "enlace"            => trim($entrada["enlace"] ?? ""),
        "ejemplares"        => trim((string) ($entrada["ejemplares"] ?? "")),
    ];

    // Tipo
    if (!array_key_exists($d["tipo"], TIPOS_LIBRO)) {
        $errores["tipo"] = "Indica si el libro es físico o virtual.";
    }

    // Título
    if ($d["titulo"] === "") {
        $errores["titulo"] = "El título es obligatorio.";
    } elseif (mb_strlen($d["titulo"]) < 2 || mb_strlen($d["titulo"]) > 150) {
        $errores["titulo"] = "El título debe tener entre 2 y 150 caracteres.";
    }

    // Autor
    if ($d["autor"] === "") {
        $errores["autor"] = "El autor es obligatorio.";
    } elseif (mb_strlen($d["autor"]) > 120) {
        $errores["autor"] = "El autor no puede pasar de 120 caracteres.";
    }

    // ISBN
    if ($d["isbn"] === "") {
        $errores["isbn"] = "El ISBN es obligatorio.";
    } elseif (!ctype_digit($d["isbn"]) || !in_array(strlen($d["isbn"]), [10, 13], true)) {
        $errores["isbn"] = "El ISBN debe tener 10 o 13 números.";
    } else {
        // ¿Ya existe en otro libro?
        $consulta = $conexion->prepare("SELECT id FROM libros WHERE isbn = ? AND id <> ?");
        $consulta->execute([$d["isbn"], $idActual ?? 0]);
        if ($consulta->fetch()) {
            $errores["isbn"] = "Ya existe otro libro con ese ISBN.";
        }
    }

    // Editorial
    if ($d["editorial"] === "") {
        $errores["editorial"] = "La editorial es obligatoria.";
    } elseif (mb_strlen($d["editorial"]) > 100) {
        $errores["editorial"] = "La editorial no puede pasar de 100 caracteres.";
    }

    // Fecha de publicación: formato AAAA-MM-DD, fecha real y no futura
    $fecha = DateTime::createFromFormat("Y-m-d", $d["fecha_publicacion"]);
    if ($d["fecha_publicacion"] === "") {
        $errores["fecha_publicacion"] = "La fecha de publicación es obligatoria.";
    } elseif (!$fecha || $fecha->format("Y-m-d") !== $d["fecha_publicacion"]) {
        $errores["fecha_publicacion"] = "La fecha de publicación no es válida.";
    } elseif ($fecha > new DateTime("today")) {
        $errores["fecha_publicacion"] = "La fecha de publicación no puede ser futura.";
    }

    // Descripción
    if ($d["descripcion"] === "") {
        $errores["descripcion"] = "Escribe una descripción o reseña corta.";
    } elseif (mb_strlen($d["descripcion"]) > 500) {
        $errores["descripcion"] = "La descripción no puede pasar de 500 caracteres.";
    }

    // Carrera: debe existir en la tabla carreras
    $carreraValida = false;
    if (ctype_digit((string) $d["carrera_id"])) {
        $consulta = $conexion->prepare("SELECT id FROM carreras WHERE id = ?");
        $consulta->execute([$d["carrera_id"]]);
        $carreraValida = (bool) $consulta->fetch();
    }
    if (!$carreraValida) {
        $errores["carrera_id"] = "Selecciona la carrera a la que pertenece el libro.";
    }

    // Reglas según el tipo
    if ($d["tipo"] === "virtual") {
        if ($d["enlace"] === "") {
            $errores["enlace"] = "Un libro virtual necesita el enlace donde se consulta.";
        } elseif (!filter_var($d["enlace"], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $d["enlace"])) {
            $errores["enlace"] = "El enlace debe empezar con http:// o https://";
        }
        $d["ejemplares"] = 0;           // un libro virtual no tiene ejemplares físicos
    } elseif ($d["tipo"] === "fisico") {
        $ejemplares = filter_var($d["ejemplares"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]);
        if ($d["ejemplares"] === "") {
            $errores["ejemplares"] = "Indica cuántos ejemplares hay.";
        } elseif ($ejemplares === false) {
            $errores["ejemplares"] = "Los ejemplares deben ser un número entero entre 1 y 500.";
        } else {
            $d["ejemplares"] = $ejemplares;
        }
        $d["enlace"] = null;            // un libro físico no guarda enlace
    }

    $d["carrera_id"] = (int) $d["carrera_id"];

    return [$d, $errores];
}
