<?php
// =============================================================
//  config/conexion.php — Conexión única con MySQL (PDO)
// =============================================================
//  Se reutiliza la conexión de la Semana 05, ahora en la carpeta
//  config/ para separarla de las páginas públicas.
//  ⚠️ Datos locales de XAMPP (root sin contraseña).
// =============================================================

$servidor  = "localhost";
$baseDatos = "biblioteca_universitaria";
$usuario   = "root";
$password  = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("❌ Error de conexión con la base de datos: " . $e->getMessage());
}
