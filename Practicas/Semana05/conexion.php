<?php
// =============================================================
//  conexion.php — Conexión de PHP con MySQL
// =============================================================
//  Este es el ÚNICO archivo que sabe cómo conectarse.
//  Los demás solo hacen:  require "conexion.php";
//
//  Uso PDO (PHP Data Objects), que trabaja con MySQL y MariaDB
//  y permite consultas preparadas de forma sencilla.
//
//  ⚠️ Estos son los datos de XAMPP en mi computadora local
//  (usuario root sin contraseña). NO son credenciales reales.
//  En la Semana 08 (seguridad) se mueven a un archivo aparte
//  que no se sube a GitHub.
// =============================================================

$servidor = "localhost";
$baseDatos = "biblioteca_universitaria";
$usuario  = "root";
$password = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepción
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglo con nombres
        ]
    );
} catch (PDOException $e) {
    // Mensaje entendible para mí mientras desarrollo.
    // (En la Semana 08 se cambia por un mensaje genérico.)
    die("❌ Error de conexión con la base de datos: " . $e->getMessage());
}
