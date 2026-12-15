# Semana 03 - CSS

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ · **Fecha:** ✏️

> ⚠️ **Nota para mí:** lo que tiene ✏️ lo lleno con lo que **yo observé**. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

Hasta la Semana 02 mi sistema ya funcionaba, pero parecía una página de prueba: texto negro sobre fondo blanco y todo amontonado. Esta semana le di **presentación** con CSS para que empiece a parecer un sistema real de biblioteca. No cambié la lógica de PHP; solo agregué una hoja de estilos externa y ordené el HTML en encabezado, menú, contenido y pie de página.

---

## Aplicación web

Sigo con el mismo proyecto. La página de inicio ahora tiene:

- **Encabezado** con el nombre del sistema.
- **Menú** con las secciones que tendrá el sistema final: Inicio, Biblioteca física, Biblioteca virtual, Consultar y Registro.
- **Tarjetas de resumen** con el total de libros, físicos, virtuales y disponibles.
- **Tabla del catálogo** con libros de ejemplo (todavía no hay base de datos).
- Los **dos formularios** de la semana pasada, ya diseñados.
- **Pie de página**.

| Archivo | Qué hace |
|---|---|
| `index.php` | Página principal con la nueva estructura |
| `procesar.php` | Igual que la Semana 02, pero con el mismo diseño |
| `datos.php` | Carreras, tipos de libro y libros de ejemplo |
| `estilos.css` | **Nuevo.** Toda la presentación del sistema |

---

## HTML utilizado

Usé etiquetas que describen para qué sirve cada parte, en lugar de puros `<div>`: `<header>`, `<nav>`, `<main>`, `<section>`, `<article>` y `<footer>`. Así el código se entiende mejor y el CSS es más ordenado.

---

## Hoja de estilos

Conecté la hoja desde el `<head>` de cada página:

```html
<link rel="stylesheet" href="estilos.css">
```

No puse el CSS dentro de `index.php` porque así un solo archivo controla el diseño de todas las páginas. Si cambio el color principal, cambia en todo el sistema.

Al inicio de la hoja definí **variables de color** (`--azul`, `--dorado`, etc.). Con eso, si el día de mañana la universidad pide otros colores, solo cambio esas líneas.

**Experimento inicial (¿qué hace CSS?):**
- Cambié: ✏️ _(ej. el color del título y el fondo)_
- Qué pasó al guardar y recargar: ✏️

📸 _Captura: página ANTES de CSS (Semana 02) y DESPUÉS (Semana 03)_

---

## Selectores CSS

Un selector le dice al CSS **a qué elementos** aplicar el estilo.

| Tipo | Ejemplo en mi proyecto | Para qué |
|---|---|---|
| Por elemento | `body`, `h1`, `a` | Estilos generales de toda la página |
| Por clase | `.boton`, `.tarjeta`, `.tabla` | Elementos que se repiten |
| Combinado | `.campo input:focus` | Cuando el usuario está escribiendo en un campo |
| Pseudoclase | `.tabla tbody tr:hover` | Al pasar el mouse sobre una fila |

**Clase vs id:** una **clase** se puede repetir en muchos elementos (todos los botones usan `.boton`). Un **id** debe ser único en la página. Usé id solo donde lo necesita el HTML (en los `label for="..."` y para los enlaces del menú como `#registrar`), y para diseño usé clases.

Organicé las clases con un patrón: `bloque`, `bloque__parte` y `bloque--variante` (ej. `.tarjeta`, `.tarjeta__numero`, `.tarjeta--destacada`). Así sé de un vistazo a qué pertenece cada estilo.

**¿Qué pasó cuando dos estilos le pegaban al mismo elemento?** ✏️ _(prueba poner un color en `.boton` y otro en `.boton--secundario`; ¿cuál gana y por qué?)_

---

## Modelo de caja

Cada elemento es una caja con cuatro capas: **contenido → padding → border → margin**.

**Experimento** con la clase `.tarjeta`:

| Cambio | Qué observé |
|---|---|
| Aumenté `padding` de 18px a 40px | ✏️ |
| Cambié `border` a `5px solid red` | ✏️ |
| Agregué `margin: 30px` | ✏️ |

- **margin:** ✏️ _(con tus palabras, según lo que viste)_
- **padding:** ✏️
- **border:** ✏️
- **Diferencia entre margin y padding:** ✏️

Usé `box-sizing: border-box` en todo el sistema para que el padding y el borde **no hagan más ancha** la caja. Sin eso, los campos del formulario se salían del panel.

📸 _Captura: experimento del modelo de caja (puede ser desde F12 → Elements → Computed, donde se ve el dibujo de la caja)_

---

## Margin

Lo usé para separar elementos entre sí; por ejemplo, la separación entre paneles (`margin-bottom: 24px`) y para centrar el contenedor (`margin: 0 auto`).

## Padding

Lo usé para el espacio interno; por ejemplo, el aire dentro de las tarjetas, paneles, botones y celdas de la tabla.

## Border

Lo usé en los paneles, en los campos del formulario y como detalle de color en la orilla izquierda de las tarjetas (`border-left: 5px solid`).

---

## Flexbox

Flexbox acomoda elementos en fila o en columna y reparte el espacio. Lo usé en:

| Sección | Propiedades | Resultado |
|---|---|---|
| Menú | `display: flex; flex-wrap: wrap` | Enlaces en fila que bajan de renglón si no caben |
| Tarjetas | `justify-content: space-between; gap` | Cuatro tarjetas del mismo tamaño |
| Formularios (consulta y registro) | `.columnas` con `flex: 1` y `flex: 2` | El formulario de registro ocupa el doble que el de consulta |
| Campos | `.fila` | Dos campos lado a lado |
| Encabezado | `align-items: center` | Ícono y texto centrados verticalmente |
| Body | `flex-direction: column` | El pie de página siempre queda abajo |

**Experimento:** cambié `justify-content` del menú.
- Con `center`: ✏️
- Con `space-between`: ✏️
- Con `align-items: center` en el encabezado: ✏️

---

## Diseño del formulario

- Cada campo está en un `.campo` con su `label` arriba.
- Los campos obligatorios tienen un **asterisco rojo**.
- Al hacer clic en un campo, el borde cambia de color y aparece un brillo suave (`:focus`). Así el usuario sabe dónde está escribiendo.
- Los botones tienen dos estilos: principal (**Registrar**) y claro (**Limpiar**), para que se note cuál es la acción importante.
- En el celular los campos se ponen uno debajo del otro.

📸 _Captura: formulario antes y después de CSS_

---

## Diseño de la tabla

- Encabezado azul con texto blanco.
- Filas alternadas y cambio de color al pasar el mouse.
- Etiquetas de colores para el **tipo** (Físico/Virtual) y la **disponibilidad** (disponibles/Prestado/En línea).
- La tabla está dentro de `.tabla-contenedor` con `overflow-x: auto`; en el celular se desliza de lado en lugar de romper el diseño.

📸 _Captura: tabla estilizada_

---

## Diseño adaptable

Diseño adaptable significa que la página se acomoda al tamaño de la pantalla. Es importante porque los alumnos van a consultar el catálogo desde el celular.

Usé dos reglas `@media`:

- **Hasta 800px:** las dos columnas de formularios y los campos lado a lado se apilan.
- **Hasta 600px:** el menú se acomoda en dos columnas, las tarjetas quedan de dos en dos y los botones ocupan todo el ancho.

**Prueba:** reduje la ventana / usé F12 → ícono de celular (Toggle device toolbar).
- Qué observé: ✏️

📸 _Captura: vista de celular_

---

## Herramientas de desarrollador

Usé F12 → **Elements** y di clic en un elemento.

- ¿Qué información encontré (clases, estilos, estilos tachados)? ✏️
- ¿Pude cambiar CSS temporalmente? ✏️
- ¿Se quedaron los cambios al recargar? ✏️
- ¿Cómo me ayuda para encontrar errores? ✏️

📸 _Captura: pestaña Elements con los estilos de un elemento_

---

## Experimentos realizados

### Experimento 1 — Cambiar la apariencia
| Cambio | Qué esperaba | Qué pasó | ¿Funcionó? |
|---|---|---|---|
| ✏️ | ✏️ | ✏️ | ✏️ |
| ✏️ | ✏️ | ✏️ | ✏️ |

### Experimento 2 — Romper el diseño
- **Qué rompí:** ✏️ _(ej. borré la `}` de `.encabezado`)_
- **Qué pasó:** ✏️ _(¿se afectó solo ese bloque o también los siguientes?)_
- **Causa:** ✏️
- **Solución:** ✏️

### Experimento 3 — Cambiar una clase
Cambié en el HTML `class="tarjetas"` por `class="tarjetass"` sin cambiar el CSS.
- **Qué pasó:** ✏️
- **¿Por qué dejó de aplicarse el estilo?** ✏️

📸 _Captura: diseño roto y diseño corregido_

---

## Problemas encontrados

### Problema 1
- **¿Qué ocurrió?** ✏️
- **¿Qué pensé que era?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué probé?** ✏️
- **Resultado:** ✏️
- **Aprendizaje:** ✏️

> 💡 Un problema común: Chrome guarda el CSS en caché y no se ven los cambios. Se arregla con **Ctrl + F5**. Si te pasó, documéntalo aquí.

## Soluciones aplicadas

| Problema | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Investigación

- **CSS:** lenguaje que define cómo se ve el HTML: colores, tamaños, espacios y acomodo.
- **Selector:** la parte de la regla que indica a qué elementos se aplica.
- **Clase:** nombre reutilizable para aplicar el mismo estilo a varios elementos.
- **id:** nombre único para un solo elemento.
- **Modelo de caja:** cada elemento es una caja con contenido, relleno, borde y margen.
- **margin:** espacio de afuera, entre una caja y las demás.
- **padding:** espacio de adentro, entre el borde y el contenido.
- **border:** la línea que rodea la caja.
- **Flexbox:** forma de acomodar elementos en fila o columna y repartir el espacio.
- **`display: flex`:** convierte un contenedor en flexible; sus hijos se acomodan en fila.
- **`justify-content`:** reparte los elementos en la dirección principal (horizontal en una fila).
- **`align-items`:** los alinea en la otra dirección (vertical en una fila).
- **Diseño adaptable:** que la página se vea bien en computadora, tablet y celular.
- **`@media`:** regla que aplica estilos solo cuando se cumple una condición, como un ancho máximo de pantalla.

---

## Relación entre HTML, CSS y PHP

| Tecnología | Qué hace en mi sistema | ¿Dónde se ejecuta? |
|---|---|---|
| PHP | Calcula los totales y genera el HTML | Servidor |
| HTML | Estructura: encabezado, tabla, formulario | Navegador |
| CSS | Presentación: colores, espacios, acomodo | Navegador |

- **¿Quién interpreta el CSS?** El navegador. PHP ni siquiera lo lee; el navegador pide `estilos.css` en una **segunda solicitud** después de recibir el HTML. _(Compruébalo en Network: ¿cuántas solicitudes ves al cargar la página?)_ ✏️
- **¿Por qué CSS no reemplaza a HTML?** Porque CSS solo le da forma a algo que ya existe. Sin HTML no hay qué pintar.
- **¿Por qué CSS no reemplaza a PHP?** Porque CSS no puede calcular ni procesar datos; solo cambia cómo se ven.
- **¿Qué pasa si el archivo CSS no existe?** ✏️ _(cámbiale el nombre en el `<link>` y observa; en Network sale un código…)_
- **¿Qué pasa si la clase del HTML no coincide con el CSS?** El estilo no se aplica; lo comprobé en el Experimento 3.

---

## Antes y después

| Antes (Semana 02) | Después (Semana 03) |
|---|---|
| 📸 ✏️ | 📸 ✏️ |

---

## Reflexión final

✏️ _4 o 5 líneas tuyas. Guía: ¿qué parte del diseño te costó más? ¿Qué aprendiste del modelo de caja? ¿Tu sistema ya se ve como algo que usaría la biblioteca de tu universidad?_
