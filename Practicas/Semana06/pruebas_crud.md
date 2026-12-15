# Pruebas funcionales del CRUD — Semana 06

> Llena **Resultado obtenido** y **Estado** con lo que pasó al probar. Estado: ✅ Correcta · ❌ Incorrecta · ⏳ Pendiente.

| # | Prueba | Datos de prueba | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Registrar un libro con datos válidos | Físico · "Química general" · Raymond Chang · ISBN 9786071509284 · McGraw-Hill · 2013-01-01 · ISC · 2 ejemplares | Se guarda, aparece en la lista y en MySQL | ✏️ | ✏️ |
| 2 | Registrar dejando vacío un campo obligatorio | Sin título | No se guarda; el título aparece en rojo con su mensaje | ✏️ | ✏️ |
| 2b | Igual que la 2, con JavaScript desactivado | Sin título | PHP rechaza y muestra el mismo error | ✏️ | ✏️ |
| 3 | Consultar el libro recién creado | — | Aparece en el catálogo con sus datos | ✏️ | ✏️ |
| 4 | Editar uno de sus campos y guardar | Ejemplares de 2 a 5 | Mensaje "Los cambios se guardaron" | ✏️ | ✏️ |
| 5 | Recargar y verificar que el cambio persiste | F5 en el catálogo + `SELECT` | Sigue en 5 | ✏️ | ✏️ |
| 6 | Editar un identificador inexistente | `editar.php?id=9999` | Regresa al catálogo con "El libro no existe" | ✏️ | ✏️ |
| 6b | Editar con un id inválido | `editar.php?id=abc` | Regresa con "La solicitud no es válida" | ✏️ | ✏️ |
| 7 | Cancelar la confirmación de eliminación | Clic en Eliminar → Cancelar | El libro sigue en la lista | ✏️ | ✏️ |
| 8 | Eliminar un libro de prueba | Clic en Eliminar → Aceptar | Desaparece de la lista; en MySQL `activo = 0` | ✏️ | ✏️ |
| 8b | Intentar eliminar abriendo la URL | `eliminar.php?id=1` en la barra | No borra nada; regresa con "solicitud no válida" | ✏️ | ✏️ |
| 9 | ISBN repetido | ISBN de un libro existente | "Ya existe otro libro con ese ISBN" | ✏️ | ✏️ |
| 10 | Libro virtual sin enlace | Tipo virtual, enlace vacío | Error en el campo Enlace | ✏️ | ✏️ |
| 11 | Fecha de publicación futura | 2030-01-01 | "No puede ser futura" | ✏️ | ✏️ |
| 12 | Lista vacía | _(solo en una base de prueba)_ `UPDATE libros SET activo = 0;` | Mensaje "Todavía no hay libros" | ✏️ | ✏️ |
| 13 | Diseño y navegación | Recorrer catálogo → registrar → editar | Estilos y menú funcionan en todas las páginas | ✏️ | ✏️ |

**Comprobación en MySQL** (para las pruebas 1, 5 y 8):

```sql
SELECT id, titulo, ejemplares, activo FROM libros ORDER BY id DESC LIMIT 5;
```

📸 _Captura de las pruebas 1, 4, 7, 8 y la consulta en MySQL_
