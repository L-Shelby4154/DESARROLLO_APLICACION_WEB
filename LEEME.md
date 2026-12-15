# 📚 Sistema de Biblioteca Universitaria

Proyecto integrador de **Desarrollo de Aplicaciones Web**: sistema para administrar el catálogo de libros físicos y virtuales de la biblioteca, organizados por carrera.

## Estado del proyecto

| Semanas | Tema | Dónde está |
|---|---|---|
| 01–05 | PHP, formularios, CSS, JavaScript, MySQL | `Practicas/Semana01` … `Semana05` (cada una completa) |
| 06–07 | CRUD de libros + login y sesiones | Aplicación en `public/`, `includes/`, `config/`, `database/` |

## Requisitos

- PHP 8.1 o superior con PDO MySQL
- MySQL o MariaDB
- Apache (XAMPP en Windows o Apache en Ubuntu)

## Instalación (Windows con XAMPP)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\biblioteca\`.
2. En el panel de XAMPP enciende **Apache** y **MySQL**.
3. Crea la base de datos con datos de demostración (borra la base si ya existe):
   ```
   C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\biblioteca\database\biblioteca.sql
   ```
   (o abre `database/biblioteca.sql` en phpMyAdmin / MySQL Workbench y ejecútalo)
4. Crea tu cuenta de prueba desde la carpeta del proyecto:
   ```
   cd C:\xampp\htdocs\biblioteca
   C:\xampp\php\php.exe database\crear_usuario.php
   ```
5. Abre `http://localhost/biblioteca/public/` e inicia sesión.

> Los datos de conexión están en `config/conexion.php` (XAMPP: usuario `root`, sin contraseña).

## Estructura

```
biblioteca/
├── config/        conexión con MySQL
├── database/      script SQL, cambios por semana y creación de usuarios
├── includes/      funciones, validaciones, protección de páginas
├── public/        páginas que abre el navegador (+ css/ y js/)
└── Practicas/     evidencias de cada semana
```
