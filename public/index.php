<?php
// Punto de entrada: si hay sesión va al panel; si no, al login.
session_start();
header("Location: " . (isset($_SESSION["usuario_id"]) ? "panel.php" : "login_form.php"));
exit;
