# Práctica 07 — Login, sesiones y páginas protegidas

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ · **Fecha:** ✏️

> ⚠️ **Nota para mí:** lo que tiene ✏️ lo lleno con lo que **yo observé**. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

Con el CRUD cualquiera que abriera la dirección podía registrar o dar de baja libros. Eso no puede pasar en la biblioteca real. Esta semana agregué **inicio de sesión**: solo quien tiene usuario y contraseña puede entrar a las páginas internas, la sesión se mantiene mientras navega y se cierra cuando sale.

---

## Funcionalidad implementada

| Pieza | Archivo | Qué hace |
|---|---|---|
| Tabla de usuarios | `database/biblioteca.sql` | Guarda nombre, usuario, correo, **hash** de la contraseña y si está activo |
| Crear usuario de prueba | `database/crear_usuario.php` | Script de **terminal** que convierte la contraseña con `password_hash()` |
| Formulario de acceso | `public/login_form.php` | Usuario y contraseña, por POST |
| Verificación | `public/login.php` | Consulta preparada + `password_verify()` + sesión |
| Panel principal | `public/panel.php` | Saluda al usuario y muestra el resumen del catálogo |
| Protección | `includes/proteger.php` | Si no hay sesión, manda al login |
| Cierre de sesión | `public/logout.php` | Vacía la sesión, borra la cookie y la destruye |

### Flujo

```
Usuario → login_form.php → login.php
            ¿usuario existe, está activo y password_verify() = true?
               ├── NO → login_form.php con mensaje genérico
               └── SÍ → session_regenerate_id() → $_SESSION → panel.php
panel / catálogo / registrar / editar / eliminar → proteger.php revisa la sesión
logout.php → sesión destruida → ya no se puede entrar por la dirección directa
```

---

## Archivos modificados o creados

- **Nuevos:** `includes/proteger.php`, `public/login_form.php`, `public/login.php`, `public/logout.php`, `public/panel.php`, `database/crear_usuario.php`, `database/cambios/semana07_usuarios.sql`.
- **Modificados:** `listar.php`, `crear.php`, `editar.php` y `eliminar.php` (ahora empiezan con `require proteger.php`); el encabezado muestra el nombre del usuario y el botón **Cerrar sesión**; `index.php` decide si mandar al panel o al login.

---

## Tablas de la base de datos utilizadas

**`usuarios`**: `id`, `nombre`, `usuario` (único), `correo` (único), `password_hash`, `activo`, `creado_en`.

Si ya tenía la base de la Semana 06, solo ejecuté `database/cambios/semana07_usuarios.sql`. ✏️ _(¿cuál usaste?)_

### Cómo creé el usuario de prueba

En la terminal, desde la carpeta del proyecto:

```
C:\xampp\php\php.exe database\crear_usuario.php      (Windows)
php database/crear_usuario.php                       (Ubuntu)
```

El script pide los datos y guarda el **hash** de la contraseña. Lo hice como script de terminal y no como página web porque está **fuera de `public/`**: nadie puede ejecutarlo desde el navegador y no hay que acordarse de borrarlo. Usé una contraseña de **demostración**, no una real.

📸 _Captura: script creando el usuario_
📸 _Captura: `SELECT usuario, password_hash FROM usuarios;` mostrando que se guarda un hash que empieza con `$2y$`_

---

## Detalles de seguridad que cuidé

- **Hash, no texto plano:** `password_hash()` genera un texto distinto cada vez, aunque la contraseña sea la misma. Con `password_verify()` se compara sin necesidad de "descifrar" nada.
- **Mensaje genérico:** si falla, siempre dice "No fue posible iniciar sesión con esas credenciales". No digo si el usuario existe, para no darle pistas a alguien que quiera adivinar cuentas.
- **Usuario inactivo:** aunque la contraseña sea correcta, si `activo = 0` no entra.
- **`session_regenerate_id(true)`:** al entrar, el identificador de sesión cambia. Si alguien tenía el identificador viejo, ya no le sirve.
- **Solo lo necesario en la sesión:** id, nombre y usuario. **Nunca** la contraseña ni el hash.
- **Protección en el servidor:** `proteger.php` se ejecuta antes de cualquier HTML. Ocultar un enlace no protege nada; lo que protege es que PHP revise la sesión.
- **Cierre de sesión completo:** vacío `$_SESSION`, borro la cookie y destruyo la sesión.

---

## Sesiones: lo que entendí

HTTP **no recuerda** nada entre una solicitud y otra. La sesión resuelve eso: PHP guarda los datos del usuario **en el servidor** y le da al navegador una **cookie** con un identificador (`PHPSESSID`). En cada solicitud el navegador manda esa cookie y PHP sabe quién es.

**Comprobación:** F12 → **Application** → **Cookies** → `localhost`.
- ¿Qué cookie apareció al iniciar sesión? ✏️
- ¿Cambió su valor al iniciar sesión (por `session_regenerate_id`)? ✏️
- ¿Qué pasó con la cookie al cerrar sesión? ✏️

📸 _Captura: cookie de sesión en Application_

---

## Pruebas realizadas

Documentadas en [`pruebas_login.md`](pruebas_login.md).

## Resultado de cada prueba

✏️ _Resumen breve._

---

## Errores encontrados

### Error 1
- **¿Qué ocurrió?** ✏️
- **¿Qué pensé que era?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué probé?** ✏️
- **Resultado:** ✏️

> 💡 Errores típicos: *"Cannot modify header information – headers already sent"* (hay un espacio o HTML antes de `session_start()` o `header()`), o el login siempre falla porque el usuario se insertó a mano con la contraseña sin hash.

## Soluciones aplicadas

| Error | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Evidencias

- 📸 Formulario de login
- 📸 Mensaje genérico con contraseña incorrecta
- 📸 Panel con el nombre del usuario
- 📸 Intento de abrir `panel.php` sin sesión → redirige al login (Network: código 302)
- 📸 Cierre de sesión y nuevo intento de abrir el panel
- 📸 Contraseña como hash en la base de datos

---

## Reflexión final

✏️ _4 o 5 líneas tuyas. Guía: ¿por qué crees que no se debe guardar la contraseña original? ¿Qué te sorprendió de las sesiones y las cookies? ¿Qué tipos de usuario necesita la biblioteca (pista: Semana 09)?_
