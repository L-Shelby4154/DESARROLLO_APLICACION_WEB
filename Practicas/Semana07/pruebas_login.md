# Pruebas del login y las sesiones — Semana 07

> Llena **Resultado obtenido** y **Estado** con lo que pasó. Usa la cuenta de demostración que creaste (no pongas aquí su contraseña).

| # | Prueba | Pasos | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Credenciales correctas | Usuario y contraseña de prueba | Entra a `panel.php` | ✏️ | ✏️ |
| 2 | Contraseña incorrecta | Usuario correcto, contraseña mal | "No fue posible iniciar sesión con esas credenciales" | ✏️ | ✏️ |
| 3 | Usuario inexistente | `usuario_que_no_existe` | **El mismo** mensaje genérico | ✏️ | ✏️ |
| 4 | Campos vacíos | Enviar sin datos | "Escribe tu usuario y tu contraseña" | ✏️ | ✏️ |
| 5 | Panel sin sesión | Abrir `public/panel.php` en ventana de incógnito | Redirige al login | ✏️ | ✏️ |
| 6 | Otras páginas sin sesión | `listar.php`, `crear.php`, `editar.php?id=1` | Redirigen al login | ✏️ | ✏️ |
| 7 | Navegar con sesión | Panel → Catálogo → Registrar | Funciona sin pedir login otra vez | ✏️ | ✏️ |
| 8 | Nombre del usuario | Ver el encabezado | Aparece mi nombre | ✏️ | ✏️ |
| 9 | Cerrar sesión | Botón "Cerrar sesión" | Login con "Cerraste sesión correctamente" | ✏️ | ✏️ |
| 10 | Volver después de cerrar | Escribir la URL de `panel.php` | Redirige al login | ✏️ | ✏️ |
| 11 | Botón "Atrás" después de cerrar | Atrás y luego clic en un enlace | Pide login | ✏️ | ✏️ |
| 12 | Usuario inactivo | `UPDATE usuarios SET activo = 0 WHERE usuario = '...';` e intentar entrar | No entra; mensaje genérico | ✏️ | ✏️ |
| 13 | Contraseña guardada como hash | `SELECT usuario, password_hash FROM usuarios;` | Se ve un hash `$2y$...`, no la contraseña | ✏️ | ✏️ |
| 14 | CRUD con login | Registrar, editar y eliminar un libro estando dentro | Todo sigue funcionando | ✏️ | ✏️ |

> Después de la prueba 12 regresa la cuenta a `activo = 1`.

📸 _Capturas de las pruebas 1, 2, 5, 9, 10 y 13_
