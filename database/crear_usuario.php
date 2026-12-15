<?php
// =============================================================
//  database/crear_usuario.php — Crea una cuenta desde la terminal
// =============================================================
//  Se ejecuta en la TERMINAL, no en el navegador:
//
//    Windows (XAMPP):  C:\xampp\php\php.exe database\crear_usuario.php
//    Ubuntu:           php database/crear_usuario.php
//
//  Pide los datos, convierte la contraseña con password_hash()
//  y guarda la cuenta con una consulta preparada.
//  Está fuera de la carpeta public/, así que nadie puede
//  ejecutarlo desde el navegador.
//  ⚠️ Usa contraseñas de demostración, nunca una real.
// =============================================================

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Este script solo se ejecuta desde la terminal.");
}

require __DIR__ . "/../config/conexion.php";

function preguntar(string $texto): string
{
    echo $texto;
    return trim((string) fgets(STDIN));
}

echo "\n=== Crear usuario del Sistema de Biblioteca ===\n\n";

$nombre     = preguntar("Nombre completo: ");
$usuario    = preguntar("Nombre de usuario (sin espacios): ");
$correo     = preguntar("Correo: ");
$contrasena = preguntar("Contraseña (mínimo 8 caracteres): ");

$errores = [];
if ($nombre === "")                                       $errores[] = "El nombre es obligatorio.";
if (!preg_match('/^[a-zA-Z0-9_.]{3,50}$/', $usuario))     $errores[] = "El usuario debe tener de 3 a 50 letras, números, punto o guion bajo.";
if (!filter_var($correo, FILTER_VALIDATE_EMAIL))          $errores[] = "El correo no es válido.";
if (strlen($contrasena) < 8)                              $errores[] = "La contraseña debe tener al menos 8 caracteres.";

if ($errores) {
    echo "\n❌ No se creó el usuario:\n - " . implode("\n - ", $errores) . "\n";
    exit(1);
}

$hash = password_hash($contrasena, PASSWORD_DEFAULT);

try {
    $consulta = $conexion->prepare(
        "INSERT INTO usuarios (nombre, usuario, correo, password_hash) VALUES (?, ?, ?, ?)"
    );
    $consulta->execute([$nombre, $usuario, $correo, $hash]);
    echo "\n✔️ Usuario '$usuario' creado con el id " . $conexion->lastInsertId() . ".\n";
} catch (PDOException $e) {
    echo "\n❌ No se pudo crear: el usuario o el correo ya existen.\n";
    exit(1);
}
