<?php
// =============================================================
//  login.php — Verifica las credenciales con PHP
// =============================================================
//  1. Inicia la sesión antes de enviar HTML.
//  2. Busca al usuario con una consulta preparada.
//  3. Revisa que esté activo y que la contraseña coincida
//     con password_verify().
//  4. Si todo está bien: regenera el id de sesión y guarda
//     solo los datos necesarios.
//  5. Si algo falla: mensaje GENÉRICO (no se dice si falló el
//     usuario o la contraseña).
// =============================================================
session_start();
require __DIR__ . "/../config/conexion.php";
require __DIR__ . "/../includes/funciones.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirigir("login_form.php");
}

$usuario    = trim($_POST["usuario"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";

if ($usuario === "" || $contrasena === "") {
    redirigir("login_form.php?aviso=vacio");
}

$consulta = $conexion->prepare(
    "SELECT id, nombre, usuario, password_hash, activo
     FROM usuarios
     WHERE usuario = ?
     LIMIT 1"
);
$consulta->execute([$usuario]);
$fila = $consulta->fetch();

if ($fila && (int) $fila["activo"] === 1 && password_verify($contrasena, $fila["password_hash"])) {

    session_regenerate_id(true);   // id de sesión nuevo después de autenticar

    $_SESSION["usuario_id"] = (int) $fila["id"];
    $_SESSION["nombre"]     = $fila["nombre"];
    $_SESSION["usuario"]    = $fila["usuario"];

    redirigir("panel.php");
}

redirigir("login_form.php?aviso=credenciales");
