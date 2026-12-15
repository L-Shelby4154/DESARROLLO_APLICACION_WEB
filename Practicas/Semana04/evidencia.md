# Semana 04 - JavaScript

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ · **Fecha:** ✏️

> ⚠️ **Nota para mí:** lo que tiene ✏️ lo lleno con lo que **yo observé**. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

La Semana 03 hizo que mi sistema se viera bien. Esta semana quise que **respondiera** a lo que hace el usuario sin tener que ir al servidor cada vez. Con JavaScript agregué validación del formulario antes de enviarlo, mensajes que aparecen dentro de la página, el campo de enlace que solo se muestra si el libro es virtual, un contador de caracteres y un buscador rápido para el catálogo.

---

## Aplicación web

Es el mismo proyecto. Copié la Semana 03 y le agregué `script.js`.

| Archivo | Qué hace |
|---|---|
| `index.php` | Página principal; ahora tiene los `id` que usa JavaScript |
| `procesar.php` | Sigue recibiendo y **validando en PHP** |
| `datos.php` | Carreras, tipos y libros de ejemplo |
| `estilos.css` | Diseño + estilos nuevos para errores, ayuda y contador |
| `script.js` | **Nuevo.** Todo el comportamiento de la página |

---

## Archivo JavaScript

Lo conecté al final del `<body>`:

```html
<script src="script.js"></script>
</body>
```

Lo puse al final porque el navegador lee la página de arriba hacia abajo. Si el script estuviera en el `<head>`, intentaría buscar el formulario antes de que existiera.

**Prueba con la consola:** la primera línea del script es `console.log("JavaScript funcionando en el Sistema de Biblioteca");`

- ¿Dónde apareció el mensaje? ✏️ _(F12 → Console)_
- ¿Qué pasó cuando cambié el mensaje? ✏️
- ¿Qué pasó cuando escribí mal el nombre del archivo en el `<script>`? ✏️ _(revisa Console y Network)_

📸 _Captura: mensaje en la consola_

---

## Variables

| Variable | Tipo | Para qué |
|---|---|---|
| `LIMITE_DESCRIPCION` | Número (`const`) | Máximo de caracteres de la descripción |
| `MIN_EJEMPLARES` / `MAX_EJEMPLARES` | Número (`const`) | Rango permitido de ejemplares |
| `intentosDeEnvio` | Número (`let`) | Cuenta los intentos de envío; cambia cada vez |
| `formulario`, `mensaje`, `filtro`… | Elementos del DOM (`const`) | Guardan los elementos de la página que uso |
| `errores` | Arreglo (lista) | Junta los errores encontrados |

**`let` vs `const`:** con `let` el valor puede cambiar después (como el contador de intentos). Con `const` no se reasigna; lo usé para los límites y para los elementos, que siempre son los mismos.

---

## Funciones

Una función agrupa instrucciones que uso varias veces. Las mías:

| Función | Qué hace |
|---|---|
| `mostrarMensaje(tipo, titulo, lista)` | Pinta un mensaje de error o éxito dentro de la página |
| `marcarError(idCampo, texto)` | Pone el campo en rojo y escribe el aviso debajo |
| `limpiarErrores()` | Quita todas las marcas rojas |
| `tipoSeleccionado()` | Regresa "fisico", "virtual" o vacío |
| `isbnValido(isbn)` | Revisa que el ISBN tenga 10 o 13 números |
| `correoValido(correo)` | Revisa el formato del correo |
| `actualizarCampoEnlace()` | Muestra u oculta el campo de enlace |

---

## Eventos

Un evento es algo que hace el usuario (clic, escribir, cambiar una opción) y al que JavaScript puede responder.

| Evento | Elemento | Qué pasa |
|---|---|---|
| `submit` | Formulario de registro | Se valida todo antes de enviarlo |
| `change` | Botones de opción Físico/Virtual | Aparece u oculta el campo Enlace |
| `input` | Descripción | Se actualiza el contador |
| `input` | Buscador del catálogo | Se filtran las filas de la tabla |
| `click` | Botón "Mostrar ayuda" | Muestra u oculta la ayuda |
| `reset` | Formulario de registro | Limpia también los mensajes |

**¿Qué pasa si el `id` no coincide?** ✏️ _(lo pruebo en el Experimento 3)_

---

## DOM

El DOM es la forma en que el navegador representa la página para que JavaScript la pueda leer y cambiar. Cada etiqueta es un "objeto" que puedo buscar y modificar.

- **`getElementById("formRegistro")`**: busca un elemento por su `id`.
- **`querySelector('input[name="tipo"]:checked')`**: busca con un selector como los de CSS; aquí, el botón de opción marcado.
- **`querySelectorAll("#cuerpoCatalogo tr")`**: busca **todos** los que coinciden (todas las filas).

---

## Manipulación de elementos

- **`textContent`**: cambio el texto del contador y del botón de ayuda ("Mostrar ayuda" ↔ "Ocultar ayuda").
- **`classList.add / remove / toggle`**: agrego o quito clases como `oculto`, `campo--invalido` o `contador--limite`.
- **`createElement` + `appendChild`**: creo los avisos que aparecen debajo de cada campo y la lista de errores.

**Decisión importante:** JavaScript **no pone colores directamente**. Solo agrega o quita clases, y los colores están en `estilos.css`. Así cada tecnología hace lo suyo: CSS la presentación y JavaScript el comportamiento.

---

## Validación del formulario

Al presionar **Registrar libro**, JavaScript revisa:

| Campo | Validación |
|---|---|
| Título | Obligatorio, mínimo 2 caracteres |
| Autor | Obligatorio |
| ISBN | Obligatorio, 10 o 13 números |
| Ejemplares | Obligatorio, número entero entre 1 y 500 |
| Correo | Obligatorio, formato válido |
| Carrera | Selección válida |
| Tipo | Debe elegir Físico o Virtual |
| Enlace | Si es virtual: obligatorio y debe empezar con http(s):// |

Si hay errores, uso `evento.preventDefault()` para **detener el envío**. El formulario no viaja al servidor y el usuario ve qué corregir. Si todo está bien, el formulario sigue su camino normal a `procesar.php`.

### JavaScript NO reemplaza a PHP

Dejé **las mismas validaciones en PHP**. Lo comprobé así:

1. F12 → ⚙️ (Settings) → **Debugger → Disable JavaScript**. _(o desde la configuración del sitio en Chrome)_
2. Envié el formulario vacío.
3. ¿Qué pasó? ✏️

**¿Por qué?** JavaScript corre en el navegador del usuario, y el usuario lo puede desactivar o modificar. PHP corre en el servidor, donde el usuario no tiene control. La validación de JavaScript es para **comodidad** (respuesta inmediata) y la de PHP es para **seguridad**.

📸 _Captura: errores de JavaScript en el formulario_
📸 _Captura: errores de PHP con JavaScript desactivado_

---

## Mensajes dinámicos

En lugar de `alert()`, hay un `<div id="mensaje">` que JavaScript llena:
- **Error:** fondo rojo con la lista de problemas, y cada campo marcado.
- **Éxito:** fondo verde: "Datos correctos, enviando al servidor...".
- **Falta información:** aviso pequeño debajo de cada campo vacío.

Es mejor que `alert()` porque no bloquea la página y el usuario ve el error junto al campo.

📸 _Captura: mensaje de éxito_

---

## Mostrar y ocultar elementos

1. **Campo Enlace:** solo aparece cuando el tipo es **Virtual**, porque un libro físico no tiene enlace. Si cambio a Físico, se oculta y se borra lo que tenía.
2. **Ayuda del catálogo:** el botón muestra u oculta una explicación de las etiquetas.

Los dos usan la clase `.oculto` (`display: none`).

📸 _Captura: campo Enlace oculto (Físico) y visible (Virtual)_

---

## Herramientas de desarrollador

- **Console:** ¿qué información encontré? ✏️ _(intenta enviar el formulario con errores; el script escribe los errores ahí)_
- **Elements:** ¿qué pasó con las clases al marcar un error? ✏️ _(observa cómo aparece `campo--invalido` en vivo)_
- ¿Pude modificar el HTML temporalmente? ✏️
- ¿Se quedaron los cambios al recargar? ✏️
- ¿Cómo me ayuda a encontrar errores? ✏️

📸 _Captura: Console y Elements_

---

## Experimentos realizados

### Experimento 1 — Cambiar el contenido
| Elemento | Código | Esperaba | Pasó |
|---|---|---|---|
| Título | `document.querySelector(".encabezado h1").textContent = "Biblioteca UNI"` _(escríbelo en la consola)_ | ✏️ | ✏️ |
| Texto del botón | ✏️ | ✏️ | ✏️ |

### Experimento 2 — Romper JavaScript
- **Qué rompí:** ✏️ _(ej. escribí `getElementByld` con "l" en vez de "I", o borré una `}`)_
- **Error en consola:** ✏️ _(cópialo)_
- **Causa:** ✏️
- **Solución:** ✏️
- **Aprendizaje:** ✏️

### Experimento 3 — Cambiar el id
Cambié en `index.php` `id="btnAyuda"` por `id="btnMostrar"` sin tocar `script.js`.
- ¿Qué pasó? ✏️
- ¿Qué error apareció en la consola? ✏️
- ¿Cómo lo solucioné? ✏️
- ¿Qué relación hay entre HTML y JavaScript? ✏️

📸 _Captura: error en consola y corrección_

---

## Problemas encontrados

### Problema 1
- **¿Qué ocurrió?** ✏️
- **¿Qué pensé que era?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué probé?** ✏️
- **Resultado:** ✏️
- **Aprendizaje:** ✏️

## Errores de JavaScript

| Error que vi | Qué significaba |
|---|---|
| ✏️ _(ej. `Cannot read properties of null`)_ | ✏️ _(normalmente: no encontró el elemento por su id)_ |

## Soluciones aplicadas

| Problema | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Investigación

- **JavaScript:** lenguaje que corre en el navegador y le da comportamiento a la página.
- **¿Para qué sirve?** Para reaccionar a lo que hace el usuario sin recargar la página.
- **Diferencia con PHP:** JavaScript corre en el navegador del usuario; PHP corre en el servidor antes de que la página llegue.
- **Variable:** espacio con nombre para guardar un valor.
- **Función:** bloque de instrucciones con nombre que puedo usar varias veces.
- **Evento:** acción del usuario o del navegador a la que puedo responder.
- **DOM:** representación de la página como objetos que JavaScript puede leer y cambiar.
- **`getElementById()`:** obtiene un elemento por su id.
- **`querySelector()`:** obtiene el primer elemento que coincide con un selector CSS.
- **`addEventListener()`:** le dice a un elemento qué hacer cuando ocurre un evento.
- **`textContent`:** lee o cambia el texto de un elemento.
- **`classList`:** agrega, quita o alterna clases de un elemento.
- **`preventDefault()`:** cancela lo que el navegador haría normalmente; aquí, enviar el formulario.
- **Validación del lado del cliente:** revisar los datos en el navegador antes de enviarlos.
- **¿Por qué validar también en PHP?** Porque la del cliente se puede saltar.
- **Consola:** herramienta del navegador donde salen mensajes y errores de JavaScript.
- **Error de JavaScript:** problema que detiene el script; aparece en rojo en la consola con la línea.
- **Página interactiva:** página que responde a las acciones del usuario.

---

## Relación entre HTML, CSS, JavaScript y PHP

| Tecnología | Responsabilidad | Dónde corre | Ejemplo en mi sistema |
|---|---|---|---|
| HTML | Estructura | Navegador | El formulario de registro |
| CSS | Presentación | Navegador | El borde rojo de un campo con error |
| JavaScript | Interacción | Navegador | Detectar el error y agregar la clase roja |
| PHP | Procesamiento | Servidor | Volver a validar y responder |

---

## Desafío de la semana

- **¿Qué agregué?** Un **buscador rápido** en la tabla del catálogo.
- **¿Por qué?** Porque en una biblioteca lo primero que hace un alumno es buscar un libro, y así lo encuentra sin recargar la página.
- **¿Cómo funciona?** Cada vez que escribo una letra (evento `input`), JavaScript recorre las filas de la tabla, compara su texto con lo que escribí y oculta las que no coinciden. Si no queda ninguna, muestra "No hay libros que coincidan".
- **Elementos del DOM:** `#filtroCatalogo`, las filas de `#cuerpoCatalogo` y `#sinResultados`.
- **¿Qué aprendí?** ✏️

---

## Antes y después

| Antes (Semana 03) | Después (Semana 04) |
|---|---|
| El formulario se enviaba aunque estuviera vacío y el error llegaba después de ir al servidor | El error aparece al instante junto al campo |
| El campo Enlace siempre estaba visible | Solo aparece con libros virtuales |
| Había que revisar la tabla a ojo | Hay un buscador que filtra mientras escribo |

---

## Reflexión final

✏️ _4 o 5 líneas tuyas. Guía: ¿qué diferencia notaste entre validar con JavaScript y con PHP? ¿Qué error de la consola te costó más entender? ¿Qué parte de la biblioteca podría usar más JavaScript después (por ejemplo, el checador de préstamos)?_
