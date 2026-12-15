<?php
// =============================================================
//  eliminar.php — DELETE: dar de baja un libro (baja lógica)
// =============================================================
//  - Solo acepta POST (un enlace GET nunca debe borrar datos).
//  - La confirmación se pide en el navegador (script.js).
//  - No se borra la fila: se marca activo = 0 para conservar
//    el historial (más adelante, los préstamos del libro).
// =============================================================
require __DIR__ . "/../includes/proteger.php";   // exige sesión
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";
require __DIR__ . "/../includes/libros.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirigir("listar.php?msg=invalido");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if (!$id) {
    redirigir("listar.php?msg=invalido");
}

if (darDeBajaLibro($conexion, $id)) {
    redirigir("listar.php?msg=eliminado");
}

redirigir("listar.php?msg=no_existe");
