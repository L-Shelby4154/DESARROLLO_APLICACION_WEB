# Semana 05 - PHP + MySQL

> **Proyecto integrador:** Sistema de Biblioteca Universitaria
> **Alumno:** ✏️ · **Fecha:** ✏️

> ⚠️ **Nota para mí:** lo que tiene ✏️ lo lleno con lo que **yo observé en mi computadora**. Al terminar, borro esta nota y los ✏️.

---

## Objetivo

Hasta ahora mi sistema "olvidaba" todo: registraba un libro, me mostraba el resumen y, al recargar, el dato ya no existía. Esta semana conecté el sistema con **MySQL** para que los libros se **guarden de verdad** y se puedan consultar después. Ahora los números del inicio y la tabla del catálogo salen de la base de datos.

---

## Aplicación web

Mismo proyecto, ahora con base de datos.

| Archivo | Qué hace |
|---|---|
| `index.php` | Muestra resumen y catálogo **leídos de MySQL** |
| `procesar.php` | Valida y hace **INSERT** (registro) o **SELECT** (consulta) |
| `conexion.php` | **Nuevo.** El único archivo que sabe conectarse a MySQL |
| `consultas.sql` | **Nuevo.** Todas las instrucciones SQL que usé |
| `estilos.css` | Diseño (sin cambios importantes) |
| `script.js` | Validación y buscador (siguen funcionando) |

---

## Base de datos

Una base de datos es un lugar donde la información se guarda **organizada y de forma permanente**, para poder buscarla, cambiarla o relacionarla después.

**MySQL** es el programa (sistema gestor) que administra esas bases de datos. Yo uso ✏️ _(MySQL / MariaDB de XAMPP)_.

**Verificación:**
- Comando: ✏️ _(Windows: `C:\xampp\mysql\bin\mysql.exe --version` · Ubuntu: `mysql --version`)_
- Versión: ✏️
- ¿Qué función cumple MySQL en mi aplicación? Guardar los libros y las carreras para que no se pierdan cuando se cierra la página.

**Entrar desde la terminal:** ✏️ _(comando que usaste y qué apareció, por ejemplo el prompt `MariaDB [(none)]>`)_

| Comando | Resultado | Qué aprendí |
|---|---|---|
| `SHOW DATABASES;` | ✏️ | ✏️ |
| `SELECT VERSION();` | ✏️ | ✏️ |
| `EXIT;` | ✏️ | ✏️ |

📸 _Captura: versión de MySQL y acceso desde la terminal_

---

## Nombre de la base de datos

`biblioteca_universitaria`. La creé con `utf8mb4` para que acepte acentos y la ñ (títulos como "Cálculo" o "Enfermería").

---

## Tabla principal

`libros`. También creé `carreras`, porque cada libro pertenece a una de las 8 carreras y no quería escribir el nombre completo de la carrera en cada libro.

```
biblioteca_universitaria
├── carreras   (8 registros)
└── libros     (cada libro apunta a una carrera)
```

---

## Campos de la tabla

| Campo | Tipo | ¿Obligatorio? | Para qué |
|---|---|---|---|
| `id` | INT AUTO_INCREMENT | Sí (lo pone MySQL) | Identificador único |
| `titulo` | VARCHAR(150) | Sí | Título del libro |
| `autor` | VARCHAR(100) | Sí | Autor |
| `isbn` | VARCHAR(13) UNIQUE | Sí | No se puede repetir |
| `ejemplares` | INT | Sí | Copias físicas |
| `correo_registro` | VARCHAR(150) | Sí | Quién lo registró |
| `carrera_id` | INT (llave foránea) | Sí | A qué carrera pertenece |
| `tipo` | ENUM('fisico','virtual') | Sí | Solo acepta esos dos valores |
| `enlace` | VARCHAR(255) | No | Solo para libros virtuales |
| `descripcion` | TEXT | No | Reseña corta |
| `creado_en` | TIMESTAMP | Sí (automático) | Fecha de registro |

**Base de datos → tabla → campo → registro:**
- **Base de datos:** `biblioteca_universitaria` (el contenedor de todo).
- **Tabla:** `libros`.
- **Campo:** `titulo` (una característica).
- **Registro:** una fila completa, por ejemplo `1 | Cálculo de una variable | James Stewart | ...`.

📸 _Captura: `DESCRIBE libros;`_

---

## Llave primaria

Es el campo que identifica **de forma única** cada registro. En mi tabla es `id`. Aunque dos libros tuvieran el mismo título, su `id` sería diferente.

También usé una **llave foránea**: `carrera_id` apunta al `id` de la tabla `carreras`. Así MySQL no deja guardar un libro con una carrera que no existe.

**Respuestas de `DESCRIBE libros`:**
- ¿Cuál es la llave primaria? ✏️ _(columna Key = PRI)_
- ¿Qué campo usa AUTO_INCREMENT? ✏️
- ¿Qué campos usan VARCHAR? ✏️
- ¿Qué campos usan INT? ✏️
- ¿Cuáles son obligatorios? ✏️ _(Null = NO)_
- ¿Por qué importan los tipos de datos? Porque MySQL rechaza o recorta datos que no encajan, y así protegen que la información tenga sentido; por ejemplo, que `ejemplares` siempre sea un número.

---

## Tipos de datos

- **INT:** números enteros (id, ejemplares).
- **VARCHAR(n):** texto de hasta *n* caracteres (título, autor, ISBN).
- **TEXT:** texto largo (descripción).
- **ENUM:** solo permite una lista fija de valores (`fisico` o `virtual`).
- **TIMESTAMP:** fecha y hora.

**¿Por qué el ISBN es VARCHAR y no INT?** Porque algunos ISBN empiezan con 0 y un número perdería ese cero. Además, el ISBN no se suma ni se resta; es un código.

---

## AUTO_INCREMENT

Hace que MySQL ponga el `id` solo: 1, 2, 3, … Así el usuario no tiene que inventar el número. En PHP obtengo el `id` del libro recién guardado con `$conexion->lastInsertId()` y lo muestro en la confirmación.

---

## Comandos SQL utilizados

Están todos en `consultas.sql`: `CREATE DATABASE`, `USE`, `CREATE TABLE`, `DESCRIBE`, `INSERT`, `SELECT`, `WHERE`, `JOIN`, `UPDATE`, `DELETE` y `ALTER TABLE`.

📸 _Captura: base de datos creada (`SHOW DATABASES;`)_
📸 _Captura: tablas creadas (`SHOW TABLES;`)_

---

## INSERT

Guarda un registro nuevo:

```sql
INSERT INTO libros (titulo, autor, isbn, ...) VALUES ('Cálculo de una variable', 'James Stewart', '9786075228600', ...);
```

📸 _Captura: registros insertados (`SELECT * FROM libros;`)_

---

## SELECT

Consulta información. Mis consultas:

| # | Consulta | Resultado | ¿Qué información obtuve? |
|---|---|---|---|
| 1 | `SELECT * FROM libros;` | ✏️ | ✏️ |
| 2 | `SELECT titulo, autor FROM libros;` | ✏️ | ✏️ |
| 3 | `SELECT titulo, ejemplares FROM libros WHERE tipo = 'fisico';` | ✏️ | ✏️ |
| 4 | `SELECT * FROM libros WHERE isbn = '9786075228600';` | ✏️ | ✏️ |
| 5 | `SELECT COUNT(*) AS total_libros FROM libros;` | ✏️ | ✏️ |
| 6 | `SELECT ... INNER JOIN carreras ...` | ✏️ | ✏️ |

**WHERE** filtra: solo regresa los registros que cumplen la condición.

---

## Conexión PHP + MySQL

PHP y MySQL son programas diferentes. PHP tiene que **abrir una conexión** (como una llamada telefónica) con el servidor de MySQL, indicando servidor, base de datos, usuario y contraseña. Sin esa conexión, PHP no puede pedirle nada.

Usé **PDO** (PHP Data Objects). Lo elegí porque funciona con MySQL y MariaDB, avisa los errores con excepciones y hace muy fácil usar **consultas preparadas**.

## Archivo conexion.php

Puse la conexión en un solo archivo. Los demás solo hacen `require "conexion.php";`. Si cambia la contraseña, la cambio en un solo lugar.

⚠️ Mis datos son los de XAMPP local (usuario `root` sin contraseña). En una aplicación real **nunca** se suben contraseñas a GitHub. Eso lo corrijo en la Semana 08.

📸 _Captura: `conexion.php` y la página funcionando conectada_

---

## Formulario

Es el mismo formulario de registro de las semanas anteriores. La diferencia es que la lista de carreras **ya no está escrita en PHP**: sale de la tabla `carreras` y cada opción manda el `id` de la carrera.

## Guardar información

Recorrido de un registro:

1. El usuario llena el formulario y presiona **Registrar libro**.
2. **JavaScript** valida. Si hay errores, no envía.
3. El navegador manda un **POST** a `procesar.php`.
4. **PHP** vuelve a validar.
5. PHP revisa que el ISBN no exista ya.
6. PHP ejecuta un **INSERT** con consulta preparada.
7. **MySQL** guarda el registro y le asigna un `id`.
8. PHP muestra la confirmación con el `id` nuevo.

**Consultas preparadas.** En vez de pegar los datos dentro del SQL, uso signos `?` y mando los datos aparte:

```php
$insertar = $conexion->prepare("INSERT INTO libros (titulo, autor, ...) VALUES (?, ?, ...)");
$insertar->execute([$tituloLibro, $autor, ...]);
```

La práctica decía que eso se vería hasta la semana de seguridad, pero preferí hacerlo bien desde ahora. Si alguien escribe algo como `'); DROP TABLE libros; --` en el título, MySQL lo guarda como texto y no lo ejecuta.

📸 _Captura: libro registrado desde la aplicación + el mismo libro en `SELECT * FROM libros;`_

## Consultar información

El formulario **Consultar libro** (GET) hace un `SELECT ... WHERE isbn = ?` y, si elegí carrera, agrega `AND carrera_id = ?`.

## Mostrar información

En `index.php`, PHP recorre los resultados con `foreach` y arma una fila `<tr>` por cada libro. Si no hay libros, muestra "Todavía no hay libros registrados". Para mostrar los datos uso `htmlspecialchars()` (en mi función `e()`), para que un título con símbolos `<` o `>` no rompa la página.

📸 _Captura: catálogo en la página con datos de MySQL_

---

## Validaciones

Doble validación: **JavaScript** (en el navegador, para avisar rápido) y **PHP** (en el servidor, para proteger). Además, la base de datos también se protege sola: `NOT NULL`, `UNIQUE` en el ISBN y la llave foránea de carrera.

## JavaScript

Sigue validando el formulario, mostrando el campo Enlace solo para libros virtuales, contando caracteres y filtrando la tabla. Ahora el buscador filtra **libros reales** de la base de datos.

## CSS

No cambió el diseño; la tabla con datos de MySQL usa los mismos estilos de la Semana 03.

---

## Experimentos realizados

### Experimento 1 — ¿Los datos permanecen?
Hice `SELECT * FROM libros;`, salí con `EXIT;`, volví a entrar, `USE biblioteca_universitaria;` y otra vez `SELECT`.
- ¿Los datos siguen ahí? ✏️
- ¿Por qué? ✏️
- **Diferencia entre una variable de PHP y un registro de MySQL:** ✏️ _(pista: ¿qué le pasa a `$tituloLibro` cuando termina `procesar.php`?)_
- **¿Qué significa persistente?** ✏️

### Experimento 2 — Error de conexión
En `conexion.php` cambié `$baseDatos` a `"base_incorrecta"`.
- Problema: ✏️
- Error mostrado: ✏️
- Causa: ✏️
- Solución: ✏️
- Aprendizaje: ✏️

### Experimento 3 — Modificar desde MySQL
`UPDATE libros SET ejemplares = 10 WHERE id = 1;` y recargué la página.
- ¿Qué cambió? ✏️
- ¿Dónde hice el cambio? ✏️
- ¿PHP tuvo que ejecutarse para hacer el cambio? ✏️
- ¿Por qué la página muestra el valor nuevo? ✏️
- Relación entre PHP y MySQL: ✏️

### Experimento 4 — Eliminar desde MySQL
`DELETE FROM libros WHERE id = ✏️;` _(solo un libro de prueba)_
- ¿Qué ocurrió? ✏️
- ¿Qué significa WHERE aquí? ✏️
- ¿Qué pasaría con `DELETE` sin `WHERE`? ✏️

### Experimento 5 — Romper la conexión
| Dato cambiado | Error obtenido |
|---|---|
| Servidor (`localhoss`) | ✏️ |
| Usuario | ✏️ |
| Contraseña | ✏️ |

### Experimento 6 — Cambiar la estructura
`ALTER TABLE libros ADD editorial VARCHAR(100) NULL AFTER autor;`
- ¿Qué cambió en `DESCRIBE`? ✏️
- ¿Qué hace ALTER TABLE? ✏️
- ¿Qué tendría que cambiar en PHP para usar el campo nuevo? ✏️ _(el formulario, la lectura en `procesar.php`, el INSERT y la tabla del index)_

📸 _Captura de cada experimento_

---

## Problemas encontrados

### Problema 1
- **¿Qué ocurrió?** ✏️
- **¿Qué pensé que era?** ✏️
- **¿Qué investigué?** ✏️
- **¿Qué probé?** ✏️
- **Resultado:** ✏️
- **Aprendizaje:** ✏️

> 💡 Errores comunes: Apache encendido pero MySQL apagado en XAMPP ("No connection could be made"), olvidar `USE biblioteca_universitaria`, o ejecutar `consultas.sql` dos veces ("table already exists"). Si te pasó alguno, documéntalo.

## Errores de conexión

✏️ _Resume aquí lo que aprendiste del Experimento 2 y 5._

## Soluciones aplicadas

| Problema | Solución |
|---|---|
| ✏️ | ✏️ |

---

## Investigación

- **Base de datos:** colección organizada de información que se guarda de forma permanente.
- **MySQL:** sistema que administra bases de datos y entiende el lenguaje SQL.
- **Tabla:** estructura de filas y columnas sobre un tema (libros, carreras).
- **Campo:** columna; una característica del registro.
- **Registro:** fila; un elemento guardado.
- **Llave primaria:** campo que identifica cada registro sin repetirse.
- **AUTO_INCREMENT:** MySQL genera el siguiente número automáticamente.
- **VARCHAR:** texto de longitud variable con un máximo.
- **INT:** número entero.
- **CREATE DATABASE:** crea la base de datos.
- **CREATE TABLE:** crea una tabla con sus campos.
- **USE:** selecciona con qué base voy a trabajar.
- **DESCRIBE:** muestra la estructura de una tabla.
- **INSERT:** agrega registros.
- **SELECT:** consulta registros.
- **WHERE:** filtra según una condición.
- **UPDATE:** modifica registros existentes.
- **DELETE:** elimina registros.
- **Conexión PHP-MySQL:** el "puente" por el que PHP manda consultas y recibe resultados.
- **¿Por qué se necesita?** Porque son programas separados; PHP no puede leer los datos directamente.
- **Persistente:** que la información se queda aunque cierre la página o apague el servidor.
- **PHP vs MySQL:** PHP procesa y decide; MySQL guarda y busca.
- **¿Por qué JavaScript no sustituye a PHP?** Porque corre en el navegador del usuario, se puede desactivar y no tiene acceso a la base de datos.
- **¿Por qué PHP debe validar?** Porque es la última revisión antes de guardar; lo que pase de ahí queda en la base de datos.
- **¿Qué ocurre cuando PHP consulta a MySQL?** PHP manda la instrucción por la conexión, MySQL la ejecuta y regresa filas, y PHP las convierte en HTML.

---

## Relación entre PHP y MySQL

PHP es el que **habla** con el usuario y con MySQL. MySQL nunca habla directo con el navegador. PHP recibe el formulario, decide si los datos están bien, le pide a MySQL que guarde o busque, y con la respuesta arma el HTML.

## Relación entre JavaScript, PHP y MySQL

```
Usuario → JavaScript (valida en el navegador)
        → PHP (valida otra vez y decide)
        → MySQL (guarda / busca)
        → PHP (arma el HTML con la respuesta)
        → Navegador (muestra)
```

---

## Desafío de la semana

- **¿Qué agregué?** Tres cosas: el **total de libros registrados**, el **último libro registrado** y un **mensaje cuando no hay registros**. Además, las tarjetas del inicio ahora calculan totales reales con `COUNT` y `SUM` en MySQL.
- **¿Por qué?** Para que el bibliotecario vea de un vistazo cómo va el catálogo.
- **¿Cómo funciona?** El `SELECT` trae los libros ordenados del más nuevo al más viejo (`ORDER BY id DESC`); el primero es el último registrado y `count()` me da el total.
- **SQL utilizado:** `SELECT COUNT(*), SUM(tipo = 'fisico') ... FROM libros` y `SELECT ... ORDER BY l.id DESC`.
- **PHP que interviene:** `index.php` (consultas y `count()`).
- **HTML que interviene:** las tarjetas y el párrafo arriba de la tabla.
- **¿Qué aprendí?** ✏️

---

## Antes y después

| Antes (Semana 04) | Después (Semana 05) |
|---|---|
| Libros de ejemplo escritos en un arreglo de PHP | Libros guardados en MySQL |
| Al registrar, el dato se perdía | Al registrar, queda guardado y aparece en el catálogo |
| Números del resumen inventados | Números calculados por MySQL |

---

## Reflexión final

✏️ _4 o 5 líneas tuyas. Guía: ¿qué sentiste al ver tu primer libro guardado de verdad? ¿Qué error de conexión te costó más? ¿Qué tablas crees que necesitará tu sistema para los préstamos con el checador?_
