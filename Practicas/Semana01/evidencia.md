# Semana 01 - Primera página web con PHP

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ _(tu nombre)_
> **Fecha:** ✏️ _(fecha de entrega)_

> ⚠️ **Nota para mí antes de entregar:** todo lo que tiene ✏️ lo tengo que llenar con lo que **yo vi en mi computadora**. El maestro pide no inventar resultados y revisa en vivo. Al terminar, borro esta nota y todos los ✏️.

---

## Objetivo

En esta primera semana quiero que mi proyecto deje de ser solo una idea y se convierta en una página que funcione de verdad. Mi proyecto es un **sistema de biblioteca universitaria** donde alumnos, docentes y administradores podrán consultar libros físicos y virtuales organizados por carrera.

Esta semana no hice el sistema completo. Hice la primera pieza: una página generada con PHP que muestra un resumen del catálogo (cuántos libros hay, cuántos están disponibles, etc.). Lo más importante fue entender qué pasa desde que escribo la dirección en el navegador hasta que veo la página.

---

## Entorno de trabajo

| Herramienta | Versión / dato | Cómo lo comprobé |
|---|---|---|
| Sistema operativo | ✏️ | — |
| PHP | ✏️ _(ej. 8.2.12)_ | Comando `php -v` |
| Servidor web | ✏️ _(Apache de XAMPP / Apache en Ubuntu)_ | ✏️ |
| Puerto HTTP | ✏️ _(normalmente 80)_ | ✏️ _(Windows: `netstat -ano \| findstr :80` · Ubuntu: `ss -tlnp`)_ |
| Carpeta pública del servidor | ✏️ _(XAMPP: `C:\xampp\htdocs` · Ubuntu: `/var/www/html`)_ | — |
| Editor | Visual Studio Code | — |
| Navegador | Google Chrome | — |

**¿Por qué es importante saber la versión de PHP?** Porque cada versión cambia algunas cosas. Hay funciones nuevas y otras que dejan de existir. Si busco una solución en internet y es para otra versión, puede que no me funcione igual. También el servidor donde se publique el sistema debe tener una versión compatible.

**¿Por qué el proyecto no va en cualquier carpeta?** Porque el servidor web solo "sirve" los archivos que están dentro de su carpeta pública. Si pongo mi `index.php` en el escritorio, Apache no sabe que existe y no lo puede entregar al navegador. Además, eso es una medida de seguridad: el servidor no expone todos los archivos de la computadora, solo los de esa carpeta.

**¿Por qué el archivo se llama `index`?** Porque el servidor está configurado para buscar automáticamente un archivo `index` cuando pides una carpeta. Por eso puedo escribir `http://localhost/biblioteca/Practicas/Semana01/` sin poner `index.php` al final y aun así se abre.

📸 _Captura 1: `php -v` en la terminal_
📸 _Captura 2: servidor web encendido (panel de XAMPP o `systemctl status apache2`)_

---

## Aplicación web

Una aplicación web es un programa que se usa desde el navegador, sin instalar nada en la computadora del usuario. Por ejemplo, el portal de alumnos de la universidad o el correo electrónico.

La diferencia con una página "normal" es que una aplicación hace cosas con la información: la calcula, la guarda, la busca y responde según lo que pide el usuario. En mi caso, el sistema de biblioteca va a permitir consultar libros, registrar préstamos y devoluciones, y más adelante cada usuario verá solo lo que le corresponde según su rol.

---

## Cliente y servidor

**Cliente:** es quien pide algo. En la web el cliente es el **navegador** (Chrome, en mi caso). Es importante no confundirlo con el usuario: yo soy el usuario y le doy la orden al navegador, pero quien hace la solicitud es el navegador.

**Servidor:** es la computadora o el programa que recibe la solicitud, la atiende y regresa una respuesta. Ahí están guardados los archivos del sistema y ahí se ejecuta PHP.

Lo comparo con la biblioteca real: el alumno pide un libro en el mostrador (cliente), el bibliotecario lo busca en los estantes (servidor) y se lo entrega. El alumno no entra a los estantes, solo recibe el libro.

---

## HTTP

HTTP es el **conjunto de reglas** con el que se comunican el navegador y el servidor. No es un archivo ni un programa, es como el idioma que los dos entienden.

Funciona en dos pasos:

- **Solicitud (request):** el navegador pide un recurso, por ejemplo `index.php`. En la solicitud también va el método (en esta práctica fue `GET`).
- **Respuesta (response):** el servidor contesta con un **código de estado**, unos encabezados y el contenido.

Los códigos que más me sirvieron para entenderlo:

| Código | Qué significa | Ejemplo en la biblioteca |
|---|---|---|
| 200 | Todo salió bien | Me entregaron el libro que pedí |
| 404 | No se encontró el recurso | Pedí un libro que no existe en el catálogo |
| 500 | Error en el servidor | El bibliotecario tuvo un problema y no pudo atenderme |

---

## PHP

PHP es un lenguaje de programación que **se ejecuta en el servidor**. Sirve para hacer la parte "inteligente" de la página: guardar datos en variables, hacer cálculos, tomar decisiones y, al final, **escribir HTML** como resultado.

La idea clave que entendí: el navegador **no sabe PHP**. Por eso PHP tiene que trabajar antes, en el servidor, y lo que le llega al navegador ya es HTML puro.

**¿Qué parte de mi código se ejecuta en el servidor?** Todo lo que está entre `<?php` y `?>`: la declaración de variables, las operaciones y los `echo`.

---

## HTML

HTML sirve para darle **estructura** al contenido: decir qué es un título, qué es un párrafo, qué es una tabla. No hace cálculos ni toma decisiones, por eso no se considera un lenguaje de programación sino de marcado.

Quien interpreta el HTML y lo dibuja en pantalla es el navegador.

---

## localhost

`localhost` significa **"esta misma computadora"**. Cuando escribo `http://localhost/...`, el navegador le hace la solicitud a un servidor que está corriendo en mi propia PC, no en internet.

Me sirve para desarrollar y probar sin afectar a nadie. Algo que entendí: si mi compañero escribe `localhost` en **su** computadora, no ve mi página, porque `localhost` siempre apunta a la computadora donde se escribe.

---

## Variables y tipos de datos

Una variable es como una **caja con etiqueta**: la etiqueta es el nombre y adentro guardo un valor que puede cambiar. En PHP todas las variables empiezan con el signo `$` y el valor se asigna con `=`.

Estas son las variables que usé en mi página:

| Variable | Valor | Tipo de dato | Para qué la uso |
|---|---|---|---|
| `$nombreBiblioteca` | "Biblioteca Central Universitaria" | Texto (string) | Nombre que aparece en el título |
| `$responsable` | "Coordinación de Biblioteca" | Texto (string) | Quién administra |
| `$librosFisicos` | 120 | Entero (int) | Libros en estantes |
| `$librosVirtuales` | 45 | Entero (int) | Libros digitales |
| `$librosPrestados` | 18 | Entero (int) | Libros prestados ahora |
| `$carreras` | 8 | Entero (int) | Carreras con sección |
| `$diasPrestamo` | 7.5 | Decimal (float) | Duración promedio de un préstamo |
| `$sistemaActivo` | true | Booleano (bool) | Si la biblioteca está en servicio |

**Tipos de datos que identifiqué:**

- **Texto (string):** va entre comillas. Sirve para nombres, títulos, autores.
- **Entero (int):** números sin punto decimal. Sirve para cantidades de libros.
- **Decimal (float):** números con punto. Sirve para promedios o porcentajes.
- **Booleano (bool):** solo puede ser `true` o `false`. Sirve para preguntas de sí/no, como "¿el libro está disponible?".

📸 _Captura 3: código con las variables en VS Code_

---

## Operadores

| Operador | Qué hace | Dónde lo usé |
|---|---|---|
| `+` | Suma | `$totalLibros = $librosFisicos + $librosVirtuales` |
| `-` | Resta | `$librosDisponibles = $librosFisicos - $librosPrestados` |
| `*` | Multiplicación | `$librosNuevosSemestre = $carreras * 5` |
| `/` | División | `$promedioPorCarrera = $totalLibros / $carreras` |
| `.` | Concatenación (une texto) | Para armar la frase del préstamo |
| `? :` | Condición corta | Para mostrar "En servicio" o "Fuera de servicio" |

**Experimento: dividir entre cero.** Cambié temporalmente `$carreras` a `0` para ver qué pasaba con la división.

- ¿Qué esperaba? ✏️
- ¿Qué pasó realmente? ✏️ _(copia el mensaje que salió)_
- ¿Por qué? ✏️
- ¿Cómo lo regresé a la normalidad? ✏️

📸 _Captura 4: error de división entre cero_

---

## PHP + HTML

En mi archivo `index.php` conviven los dos lenguajes, pero cada uno tiene su trabajo:

- **HTML** arma la estructura: el encabezado, los títulos, la tabla y el pie de página.
- **PHP** pone la información: en los lugares donde necesito un dato abro `<?php echo ...; ?>` y PHP escribe ahí el valor.

Dividí la página en dos secciones para notar la diferencia:

- **Sección A (estática):** el encabezado está escrito directamente en HTML. Siempre dice lo mismo.
- **Sección B (dinámica):** el resumen del catálogo lo genera PHP con las variables.

**Experimento estático vs. dinámico:** cambié solo los valores de las variables de PHP.

- ¿Qué parte de la página cambió? ✏️
- ¿Qué parte se quedó igual? ✏️

**¿Cuál es la ventaja de lo dinámico?** Que cambio un dato en un solo lugar y se actualiza en toda la página, incluyendo los cálculos. Más adelante esos datos van a venir de la base de datos, así que la página se actualizará sola sin que yo toque el código.

📸 _Captura 5: página funcionando en el navegador_

---

## Experimento con herramientas de desarrollador

Abrí mi página en Chrome, presioné **F12** y fui a la pestaña **Network (Red)**. Recargué con **F5** y di clic en la solicitud.

También usé **Ver código fuente** (clic derecho → *Ver código fuente de la página*, o `Ctrl + U`).

**1. ¿Qué archivo solicitó el navegador?**
✏️

**2. ¿Qué código de respuesta recibió?**
✏️

**3. ¿Qué contenido recibió?**
✏️ _(revisa la pestaña "Response" o "Respuesta")_

**4. ¿Pude encontrar literalmente el código PHP que escribí?** _(busca `$totalLibros` o `<?php` con Ctrl + F en el código fuente)_
✏️

**5. ¿Por qué?**
✏️ _(explícalo con tus palabras según lo que viste)_

📸 _Captura 6: pestaña Network con la solicitud y el código 200_
📸 _Captura 7: código fuente de la página (`Ctrl + U`)_

---

## Pruebas realizadas

### Prueba 1 — Modificación de datos
- **Qué cambié:** ✏️ _(ej. `$librosFisicos` de 120 a 150)_
- **Qué cambió en la página:** ✏️
- **Observación:** ✏️ _(¿cambiaron también los totales calculados?)_

### Prueba 2 — Modificación de una operación
- **Qué cambié:** ✏️ _(ej. cambié el `+` del total por `-`)_
- **Resultado:** ✏️
- **Explicación:** ✏️

### Prueba 3 — Nueva variable
- **Variable que agregué:** ✏️ _(ej. `$librosDanados = 3;` y la mostré en la tabla)_
- **Resultado:** ✏️

### Prueba 4 — Eliminación de código
- **Qué eliminé temporalmente:** ✏️ _(ej. la línea donde se declara `$librosVirtuales`)_
- **Qué pasó:** ✏️ _(copia el aviso que aparece)_
- **Por qué pasó:** ✏️

### Prueba 5 — Error de sintaxis
- **Qué error provoqué:** ✏️ _(ej. quité el `;` al final de una línea)_
- **Qué mostró el navegador:** ✏️ _(copia el mensaje y la línea que indica)_
- **Cómo lo corregí:** ✏️

**Tipos de error que distinguí:**

- **Error de sintaxis:** el código está mal escrito (falta un `;`, una comilla o un paréntesis). PHP no puede ni empezar a ejecutarlo. Normalmente dice *"syntax error"* y la línea.
- **Error de ejecución:** el código está bien escrito, pero algo falla al correrlo, como dividir entre cero o usar una variable que no existe.
- **Resultado inesperado:** no sale ningún error, pero el resultado está mal porque la lógica está mal, como restar cuando quería sumar.

📸 _Captura 8: error de sintaxis en el navegador_
📸 _Captura 9: página corregida funcionando otra vez_

---

## Problemas encontrados

> Aquí registro los problemas **reales** que tuve. Si no tuve más, dejo solo los de las pruebas.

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
| ✏️ | ✏️ |

---

## ¿Qué recibe el navegador?

Este es el recorrido completo con mi propio ejemplo:

1. Escribo `http://localhost/biblioteca/Practicas/Semana01/index.php` y presiono Enter.
2. Chrome (el cliente) arma una **solicitud HTTP** pidiendo el archivo `index.php`.
3. La solicitud llega al **servidor web** (Apache) que está en mi propia computadora.
4. Apache ve que el archivo termina en `.php` y se lo pasa a **PHP**.
5. PHP ejecuta el código: guarda las variables y hace los cálculos (por ejemplo, `120 + 45 = 165`).
6. PHP genera como resultado **HTML puro**, con los números ya calculados.
7. El servidor responde con el código **200** y envía ese HTML a Chrome.
8. Chrome lee el HTML y **dibuja** la página.

**¿Por qué el navegador no necesita ejecutar PHP?** Porque cuando la respuesta le llega, el PHP ya se ejecutó en el servidor. Al navegador solo le llega el resultado, como al alumno que solo recibe la constancia impresa sin ver cómo se hizo.

✏️ _Agrega aquí una línea con lo que comprobaste en tu experimento de Network._

---

## Reflexión final

✏️ _Escribe 4 o 5 líneas tuyas. Te dejo preguntas para guiarte:_
- _¿Qué fue lo que más te costó entender?_
- _¿Qué te sorprendió al ver el código fuente en el navegador?_
- _¿Qué error te sirvió más para aprender?_
- _¿Cómo se conecta lo de esta semana con el sistema de biblioteca que quieres construir?_
