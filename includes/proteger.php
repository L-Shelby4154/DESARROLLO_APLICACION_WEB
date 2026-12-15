<?php
// =============================================================
//  includes/proteger.php — Exige sesión iniciada
// =============================================================
//  Se incluye al PRINCIPIO de cada página interna, antes de
//  enviar cualquier HTML. Si no hay sesión, manda al login.
// =============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login_form.php");
    exit;
}
