<?php
// =============================================================
//  logout.php — Cierra la sesión por completo
// =============================================================
session_start();

$_SESSION = [];   // 1. vacía los datos de la sesión

// 2. borra la cookie de sesión del navegador
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}

session_destroy();   // 3. destruye la sesión en el servidor

header("Location: login_form.php?aviso=salida");
exit;
