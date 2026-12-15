# Semana 02 - Formularios

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ _(tu nombre)_
> **Fecha:** ✏️ _(fecha de entrega)_

> ⚠️ **Nota para mí antes de entregar:** lo que tiene ✏️ lo lleno con lo que **yo observé** al probar. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

La semana pasada mi sistema solo **mostraba** información. Esta semana el usuario ya puede **enviarle** información. Agregué dos formularios relacionados con la biblioteca:

1. **Consultar libro** (por ISBN y carrera), que usa el método **GET**.
2. **Registrar libro**, que usa el método **POST**.

PHP recibe los datos, revisa que estén bien y responde con un mensaje de error o de confirmación. Todavía no se guarda nada; eso será cuando conectemos la base de datos.

---

## Aplicación web

Sigo con el mismo proyecto de la Semana 01. Conservé el resumen del catálogo y agregué los formularios. El registro de libros es una de las funciones principales que tendrá el superadministrador en el menú **Biblioteca → Registro**, así que esta práctica ya es una pieza real del sistema final.

**Archivos de esta semana:**

| Archivo | Qué hace |
|---|---|
| `index.php` | Muestra el resumen y los dos formularios |
| `procesar.php` | Recibe los datos, los valida y muestra el resultado |
| `datos.php` | Guarda la lista de las 8 carreras y los tipos de libro, para no repetirlos en dos archivos |
| `evidencia.md` | Este documento |

---

## Formulario HTML

Un formulario es la parte de la página donde el usuario **escribe o elige información** para mandarla al servidor. En HTML se hace con la etiqueta `<form>`.

Lo que entendí de sus atributos:

- **`action`**: a qué archivo se envían los datos. En mis dos formularios es `procesar.php`.
- **`method`**: cómo se envían, **GET** o **POST**.
- **`name`** (en cada campo): es el nombre con el que PHP encuentra el dato. Si un campo no tiene `name`, **su valor no se envía**. Para mí este fue el atributo más importante.

---

## Campos utilizados

| Campo | Tipo HTML | `name` | Para qué sirve |
|---|---|---|---|
| Título del libro | `text` | `titulo` | Texto obligatorio |
| Autor | `text` | `autor` | Texto obligatorio |
| ISBN | `text` | `isbn` | Identificador del libro (10 o 13 números) |
| Número de ejemplares | `number` | `ejemplares` | Dato numérico (1 a 500) |
| Correo de quien registra | `email` | `correo` | Correo del bibliotecario |
| Carrera | `select` | `carrera` | Una de las 8 carreras |
| Tipo de libro | `radio` | `tipo` | Físico o virtual |
| Enlace | `url` | `enlace` | Obligatorio solo si el libro es virtual |
| Descripción | `textarea` | `descripcion` | Reseña corta (opcional) |

**`input`**: es el campo donde el usuario escribe. Su atributo `type` cambia el comportamiento: `text` para texto libre, `number` para números, `email` para correos, etc.

---

## GET

GET manda los datos **pegados en la dirección (URL)**, después del signo `?`. Lo usé para **consultar**, porque una búsqueda no cambia nada en el sistema y es útil poder copiar la dirección.

**Experimento.** Busqué un libro y observé la URL:

- URL que apareció: ✏️ _(cópiala completa)_
- ¿Qué hay después del `?`: ✏️
- ¿Cómo se separan los campos? ✏️ _(fíjate en el `&`)_
- Cambié un valor directamente en la URL y presioné Enter. ¿Qué pasó? ✏️
- Variable de PHP que usé para recibir: `$_GET`

**Ventajas y limitaciones que observé:** ✏️

📸 _Captura: URL con los datos enviados por GET_

---

## POST

POST manda los datos **dentro del cuerpo de la solicitud**, no en la URL. Lo usé para **registrar**, porque es información que se va a guardar y no tiene por qué quedar visible en la dirección.

**Experimento.** Registré un libro y observé:

- ¿Aparecieron los datos en la URL? ✏️
- ¿Dónde los encontré? ✏️ _(F12 → Network → clic en `procesar.php` → pestaña **Payload**)_
- Variable de PHP que usé para recibir: `$_POST`

**Importante:** POST no hace los datos "secretos". Los oculta de la URL, pero se pueden ver en las herramientas de desarrollador. Lo que realmente protege la información es usar HTTPS, que veremos más adelante.

📸 _Captura: pestaña Payload con los datos enviados por POST_

---

## Recepción de datos con PHP

En `procesar.php` leo cada dato con el `name` del campo:

```php
$tituloLibro = trim($_POST["titulo"] ?? "");
$isbn        = trim($_GET["isbn"] ?? "");
```

- `$_POST["titulo"]` busca el campo cuyo `name` es `titulo`.
- `?? ""` sirve para que, si el campo no llegó, se use texto vacío en lugar de marcar error.
- `trim()` quita los espacios al inicio y al final, para que alguien no pueda "llenar" un campo solo con espacios.

**`$_GET` y `$_POST`** son variables especiales de PHP que ya vienen llenas con los datos que mandó el formulario. Cada una es como una lista donde la "etiqueta" es el `name` del campo y el contenido es lo que escribió el usuario.

---

## Validaciones

Validar es **revisar que la información tenga sentido antes de usarla**. Es necesario porque el usuario se puede equivocar, dejar campos vacíos o incluso mandar datos a propósito para romper el sistema.

**Validaciones que programé en PHP:**

| Campo | Regla |
|---|---|
| Título | Obligatorio, mínimo 2 caracteres |
| Autor | Obligatorio |
| ISBN | Obligatorio, solo números, 10 o 13 dígitos |
| Ejemplares | Obligatorio, número entero entre 1 y 500 |
| Correo | Obligatorio y con formato de correo válido |
| Carrera | Debe ser una de las 8 de la lista |
| Tipo | Solo "físico" o "virtual" |
| Enlace | **Regla del proyecto:** si el libro es virtual, el enlace es obligatorio y debe ser una URL válida |

**¿Por qué puse `novalidate` en los formularios?** Chrome también valida por su cuenta (por ejemplo, con `type="email"`) y no deja enviar el formulario. Lo desactivé para poder comprobar que **PHP** es quien valida, porque la validación del navegador se puede saltar fácilmente.

---

## Mensajes de error

Cuando algo está mal, la página muestra una lista con **cada problema y qué hacer**, no solo "Error". Por ejemplo:

- ⚠️ El ISBN debe tener 10 o 13 números. Revisa que no tenga letras.
- ⚠️ Un libro virtual necesita el enlace donde se consulta.

La idea es que el usuario sepa **qué campo** falló y **cómo corregirlo**.

📸 _Captura: mensajes de error al enviar el formulario vacío_

---

## Mensaje de confirmación

Si todo está bien, aparece **"✔️ Información recibida correctamente"** con una tabla que resume lo que el usuario capturó, para que pueda revisar que es correcto.

También usé `htmlspecialchars()` al mostrar los datos. Lo agregué porque, si alguien escribe código HTML en el título (por ejemplo `<b>hola</b>`), la página lo debe mostrar como texto y no ejecutarlo.

📸 _Captura: mensaje de confirmación con el resumen del libro_

---

## Herramientas de desarrollador

Abrí F12 → **Network**, envié cada formulario y di clic en la solicitud a `procesar.php`.

| Pregunta | GET (Consultar) | POST (Registrar) |
|---|---|---|
| Método HTTP que aparece | ✏️ | ✏️ |
| Código de respuesta | ✏️ | ✏️ |
| ¿Dónde están los datos? | ✏️ | ✏️ |
| ¿Qué devolvió el servidor? | ✏️ | ✏️ |

**¿Qué recibe el servidor?** ✏️
**¿Qué devuelve el servidor al navegador?** ✏️

📸 _Captura: Network con la solicitud GET_
📸 _Captura: Network con la solicitud POST_

---

## Experimento GET vs POST

Para comparar **el mismo envío** con los dos métodos, cambié temporalmente en `index.php` el formulario de registro de `method="POST"` a `method="GET"`.

- **Con GET observé:** ✏️
- **Con POST observé:** ✏️
- **¿Funcionó el registro con GET?** ✏️ _(pista: `procesar.php` espera el registro por POST; ¿qué mensaje salió?)_
- **Conclusión:** ✏️

Al terminar regresé el formulario a `POST`.

**¿Cuándo uso cada uno?** _(mi conclusión)_
- **GET**: para buscar o consultar, cuando no se modifica nada y sirve poder compartir el enlace.
- **POST**: para enviar información que se va a guardar o que no debe quedar en la URL.

---

## Pruebas realizadas

| # | Prueba | Datos que usé | Qué esperaba | Qué pasó |
|---|---|---|---|---|
| 1 | Formulario vacío | Nada | Lista de errores | ✏️ |
| 2 | Correo incorrecto | `usuario` | Error de correo | ✏️ |
| 3 | Número incorrecto | Ejemplares: `-3` o `abc` | Error de ejemplares | ✏️ |
| 4 | Datos correctos | ✏️ | Confirmación | ✏️ |
| 5 | Modifiqué un dato y reenvié | ✏️ | El resumen cambia | ✏️ |
| 6 | Libro virtual sin enlace | Tipo: virtual, enlace vacío | Error de enlace | ✏️ |
| 7 | Abrí `procesar.php` directo | Sin formulario | Mensaje de solicitud no válida | ✏️ |

### Modificaciones al código (Experimento 5)

- **Campo nuevo que agregué:** ✏️ _(sugerencia: `editorial` o `fecha de publicación`, que también van en el registro final)_
- **Cómo hice que PHP lo recibiera:** ✏️
- **Validación que le agregué:** ✏️
- **Mensaje de error nuevo:** ✏️
- **Cambio en el mensaje de confirmación:** ✏️

### Error provocado
- **Qué rompí:** ✏️ _(ej. cambié `name="titulo"` por `name="tituloo"` sin cambiar PHP)_
- **Qué pasó:** ✏️
- **Cómo lo encontré:** ✏️
- **Cómo lo corregí:** ✏️

---

## Problemas encontrados

### Problema 1
- **¿Qué ocurrió?** ✏️
- **¿Cuál pensaba que era la causa?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué prueba realicé?** ✏️
- **¿Cuál fue el resultado?** ✏️
- **¿Cómo lo solucioné?** ✏️
- **¿Qué aprendí?** ✏️

---

## Soluciones aplicadas

| Problema | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Investigación

1. **Formulario HTML:** es la parte de la página que permite capturar datos y mandarlos al servidor. Sin formularios, el usuario solo podría leer.
2. **input:** es el campo donde se escribe o se elige un dato. Su `type` define qué tipo de dato espera.
3. **name:** es la etiqueta con la que viaja el dato. PHP lo usa para encontrarlo. Sin `name`, el dato no se envía.
4. **action:** indica a qué archivo del servidor se mandan los datos.
5. **method:** indica cómo se mandan: GET o POST.
6. **GET:** envía los datos en la URL. Es visible, se puede guardar en favoritos y tiene límite de tamaño.
7. **POST:** envía los datos en el cuerpo de la solicitud. No se ven en la URL y sirve para información más grande o que se va a guardar.
8. **`$_GET`:** variable de PHP que contiene lo que llegó por la URL.
9. **`$_POST`:** variable de PHP que contiene lo que llegó en el cuerpo de una solicitud POST.
10. **Validación:** revisar que los datos estén completos y sean correctos antes de usarlos.
11. **Mensaje de error:** le dice al usuario qué está mal y cómo arreglarlo.
12. **Mensaje de confirmación:** le avisa al usuario que todo salió bien y le muestra lo que se recibió.

---

## Recorrido de los datos

Con mi ejemplo del registro de un libro:

1. El bibliotecario **escribe** los datos del libro en el formulario de `index.php`.
2. Presiona **"Registrar libro"**.
3. El navegador junta cada campo con su `name` y arma una **solicitud HTTP POST** hacia `procesar.php`.
4. El **servidor web** recibe la solicitud y se la pasa a **PHP**.
5. PHP encuentra los datos en **`$_POST`**.
6. PHP **valida** cada dato.
7. Si hay errores, PHP genera HTML con la lista de errores. Si todo está bien, genera HTML con la confirmación y el resumen.
8. El servidor **responde** con ese HTML (código 200).
9. El navegador **dibuja** la respuesta y el usuario la ve.

**Diferencia entre `$_GET` y `$_POST`:** los dos guardan datos del formulario. La diferencia es por dónde llegaron: `$_GET` toma lo que viene en la URL y `$_POST` lo que viene en el cuerpo de la solicitud.

---

## Reflexión final

✏️ _Escribe 4 o 5 líneas tuyas. Preguntas para guiarte:_
- _¿Qué diferencia notaste en tu sistema entre la Semana 01 y esta?_
- _¿Qué validación te pareció más importante para la biblioteca y por qué?_
- _¿Qué te sorprendió al ver los datos de POST en la pestaña Network?_
- _¿Qué crees que falta para que el registro de libros funcione "de verdad"?_
