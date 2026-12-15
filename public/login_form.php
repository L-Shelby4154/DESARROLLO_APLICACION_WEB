<?php
// =============================================================
//  login_form.php — Formulario de inicio de sesión
// =============================================================
session_start();
require __DIR__ . "/../includes/funciones.php";

// Si ya inició sesión, no tiene caso mostrar el login
if (isset($_SESSION["usuario_id"])) {
    redirigir("panel.php");
}

// Mensajes posibles (el texto nunca viene de la URL)
$avisos = [
    "credenciales" => ["error", "No fue posible iniciar sesión con esas credenciales."],
    "vacio"        => ["error", "Escribe tu usuario y tu contraseña."],
    "salida"       => ["exito", "Cerraste sesión correctamente."],
];
$aviso = $avisos[$_GET["aviso"] ?? ""] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — <?= e(NOMBRE_SISTEMA) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="pagina-login">

    <main class="login">
        <div class="login__marca">
            <span class="encabezado__icono">📚</span>
            <h1><?= e(NOMBRE_SISTEMA) ?></h1>
            <p><?= e(NOMBRE_BIBLIOTECA) ?></p>
        </div>

        <section class="panel login__panel">
            <h2 class="panel__titulo">Iniciar sesión</h2>

            <?php if ($aviso) { ?>
                <div class="mensaje mensaje--<?= $aviso[0] ?>"><?= e($aviso[1]) ?></div>
            <?php } ?>

            <form action="login.php" method="POST" class="formulario">
                <div class="campo">
                    <label for="usuario">Usuario</label>
                    <input id="usuario" name="usuario" type="text" autocomplete="username" required autofocus>
                </div>

                <div class="campo">
                    <label for="contrasena">Contraseña</label>
                    <input id="contrasena" name="contrasena" type="password" autocomplete="current-password" required>
                </div>

                <button type="submit" class="boton boton--ancho">Iniciar sesión</button>
            </form>
        </section>
    </main>

</body>
</html>
