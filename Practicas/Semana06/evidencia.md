# Práctica 06 — CRUD completo

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ · **Fecha:** ✏️

> ⚠️ **Nota para mí:** lo que tiene ✏️ lo lleno con lo que **yo observé**. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

Hasta la Semana 05 el sistema podía **guardar** y **mostrar** libros, pero si me equivocaba al registrar uno no había forma de corregirlo desde la aplicación. Esta semana construí el **CRUD completo** del catálogo: registrar, consultar, editar y dar de baja libros, todo desde el navegador y con los cambios guardados en MySQL.

| Dato | Valor |
|---|---|
| Nombre del proyecto | Sistema de Biblioteca Universitaria |
| Entidad que administro | Libros |
| Tabla de MySQL | `libros` (relacionada con `carreras`) |
| Clave primaria | `id` |
| Campos principales | tipo, título, autor, ISBN, editorial, fecha de publicación, descripción, carrera, enlace, ejemplares |
| ¿Por qué esta entidad? | El libro es el corazón de la biblioteca: sin un catálogo bien administrado no hay préstamos, búsquedas ni biblioteca virtual. |

---

## Funcionalidad implementada

| Operación | Archivo | Qué hace | Cómo lo compruebo |
|---|---|---|---|
| **CREATE** | `public/crear.php` | Registra un libro físico o virtual | Aparece en el catálogo y en `SELECT * FROM libros` |
| **READ** | `public/listar.php` | Muestra el catálogo en una tabla | Los datos coinciden con MySQL |
| **UPDATE** | `public/editar.php` | Carga el libro en el formulario y guarda los cambios | El cambio sigue después de recargar |
| **DELETE** | `public/eliminar.php` | Da de baja el libro (baja lógica) | Deja de aparecer en el catálogo |

### Decisiones que tomé

**1. Campos completos del registro.** Agregué los campos que tendrá el registro real del sistema: **editorial**, **fecha de publicación** y **descripción**, además de los que ya tenía. Todos son obligatorios. Según el tipo:
- **Físico** → pide el **número de ejemplares**.
- **Virtual** → pide el **enlace** del libro.

JavaScript muestra solo el campo que corresponde, y PHP vuelve a revisar la regla.

**2. Baja lógica en lugar de borrar.** Al eliminar no borro la fila; cambio `activo = 0`. El libro desaparece del catálogo, pero el registro sigue en la base de datos. Lo decidí porque más adelante los libros tendrán **préstamos**, y si borro un libro perdería el historial de quién lo tuvo. La práctica permite esta opción si se documenta.

**3. Un formulario para dos operaciones.** Crear y editar usan el mismo formulario (`includes/form_libro.php`). Así no repito el HTML y, si agrego un campo, lo agrego una sola vez.

**4. Las operaciones en un solo archivo.** Las consultas del CRUD están en `includes/libros.php` (funciones `crearLibro`, `listarLibros`, `buscarLibro`, `actualizarLibro` y `darDeBajaLibro`) y la validación en `validarLibro()`.

**5. Separé lo público de lo privado.** Las páginas que abre el navegador están en `public/`. La conexión (`config/`), las funciones (`includes/`) y el script SQL (`database/`) están fuera.

---

## Archivos modificados o creados

```
biblioteca/
├── config/
│   └── conexion.php          ← conexión PDO (viene de la Semana 05)
├── database/
│   └── biblioteca.sql        ← crea la base completa con datos de prueba
├── includes/
│   ├── funciones.php         ← e(), redirigir(), carreras, mensajes
│   ├── libros.php            ← operaciones CRUD + validación
│   └── form_libro.php        ← formulario compartido
└── public/
    ├── index.php             ← lleva al catálogo
    ├── listar.php            ← READ
    ├── crear.php             ← CREATE
    ├── editar.php            ← UPDATE
    ├── eliminar.php          ← DELETE (baja lógica)
    ├── css/estilos.css
    └── js/script.js
```

**URL para abrirlo:** `http://localhost/biblioteca/public/`

---

## Tablas de la base de datos utilizadas

- **`libros`**: la entidad del CRUD. Agregué `editorial`, `fecha_publicacion`, `activo` (baja lógica) y `actualizado_en` (MySQL guarda solo la fecha de la última edición).
- **`carreras`**: catálogo de las 8 carreras; cada libro tiene un `carrera_id`.

Instalación: ejecuté `database/biblioteca.sql`. ✏️ _(¿cómo lo ejecutaste? phpMyAdmin, Workbench o terminal)_

📸 _Captura: `DESCRIBE libros;`_

---

## Cómo funciona cada operación

### CREATE
1. `crear.php` muestra el formulario vacío (GET).
2. Al enviar (POST), `validarLibro()` revisa todo en el servidor, incluyendo que el ISBN no esté repetido y que la carrera exista.
3. Si hay errores, **vuelvo a mostrar el formulario con lo que el usuario ya escribió**, con cada campo con error en rojo y su mensaje.
4. Si todo está bien, `crearLibro()` hace el INSERT y regreso al catálogo con el mensaje "El libro se registró correctamente".

### READ
`listarLibros()` hace un SELECT con JOIN a `carreras` y solo trae los libros con `activo = 1`. Si no hay libros, se muestra un mensaje. Todo lo que se imprime pasa por `e()` (`htmlspecialchars`).

### UPDATE
1. `editar.php?id=5` valida que el id sea un número entero positivo.
2. Busca el libro. Si no existe, regresa al catálogo con "El libro no existe".
3. Muestra el formulario con los **valores actuales**.
4. Al guardar, valida y ejecuta `UPDATE ... WHERE id = ?`. El `WHERE` garantiza que solo cambie **ese** libro.

### DELETE
1. El botón **Eliminar** está dentro de un pequeño formulario **POST**, no en un enlace. Así nadie puede borrar un libro solo con abrir una dirección.
2. JavaScript pide **confirmación**. Si el usuario cancela, no se envía nada.
3. `eliminar.php` valida el id y hace `UPDATE libros SET activo = 0 WHERE id = ?`.

---

## Validaciones y manejo de errores

| Dónde | Qué valida |
|---|---|
| JavaScript (`js/script.js`) | Campos vacíos, ISBN de 10/13 dígitos, ejemplares 1–500, enlace http(s). Avisa sin recargar. |
| PHP (`validarLibro()`) | Lo mismo **otra vez**, más: ISBN no repetido, carrera existente, fecha real y no futura, longitudes máximas. |
| MySQL | `NOT NULL`, `UNIQUE` en ISBN, llave foránea de carrera. |

Todas las consultas que reciben datos usan **consultas preparadas** (`prepare` + `execute` con `?`).

---

## Pruebas realizadas

Las documenté en [`pruebas_crud.md`](pruebas_crud.md).

## Resultado de cada prueba

✏️ _Resumen: ¿cuántas pasaron a la primera? ¿Cuál falló y qué corregiste?_

---

## Errores encontrados

### Error 1
- **¿Qué ocurrió?** ✏️
- **¿Qué pensé que era?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué probé?** ✏️
- **Resultado:** ✏️

> 💡 Si no te salió ninguno, provoca uno con datos de prueba: en `includes/form_libro.php` cambia `name="titulo"` por `name="titlo"`, intenta guardar y observa qué responde la validación de PHP. Después regrésalo.

## Soluciones aplicadas

| Error | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Evidencias

- 📸 Catálogo con datos de MySQL
- 📸 Formulario de alta con errores marcados
- 📸 Mensaje "El libro se registró correctamente"
- 📸 Formulario de edición con los valores actuales
- 📸 Ventana de confirmación al eliminar
- 📸 Libro dado de baja: ya no aparece en el catálogo, pero en MySQL tiene `activo = 0`

---

## Reflexión final

✏️ _4 o 5 líneas tuyas. Guía: ¿por qué crees que es importante que eliminar sea POST y no un enlace? ¿Qué te pareció la baja lógica? ¿Qué parte del CRUD te costó más?_
