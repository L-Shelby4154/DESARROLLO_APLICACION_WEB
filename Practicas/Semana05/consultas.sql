-- =============================================================
--  Sistema de Biblioteca Universitaria — Semana 05
--  Instrucciones SQL utilizadas (MySQL / MariaDB)
-- =============================================================
--  Cómo ejecutarlo:
--    Windows (XAMPP):  C:\xampp\mysql\bin\mysql.exe -u root -p
--    Ubuntu:           mysql -u root -p   (o sudo mysql)
--  y después:  SOURCE ruta/a/consultas.sql;
--  También se puede pegar en phpMyAdmin o MySQL Workbench.
-- =============================================================

-- 1. Crear la base de datos (utf8mb4 acepta acentos, ñ y emojis)
CREATE DATABASE IF NOT EXISTS biblioteca_universitaria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

SHOW DATABASES;

-- 2. Seleccionarla
USE biblioteca_universitaria;
SELECT DATABASE();

-- 3. Tabla de carreras (catálogo de las 8 carreras de prueba)
CREATE TABLE carreras (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    clave   VARCHAR(5)   NOT NULL UNIQUE,
    nombre  VARCHAR(100) NOT NULL
);

-- 4. Tabla principal: libros
CREATE TABLE libros (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    titulo           VARCHAR(150) NOT NULL,
    autor            VARCHAR(100) NOT NULL,
    isbn             VARCHAR(13)  NOT NULL UNIQUE,
    ejemplares       INT          NOT NULL DEFAULT 1,
    correo_registro  VARCHAR(150) NOT NULL,
    carrera_id       INT          NOT NULL,
    tipo             ENUM('fisico', 'virtual') NOT NULL,
    enlace           VARCHAR(255) NULL,
    descripcion      TEXT         NULL,
    creado_en        TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id)
);

-- 5. Revisar la estructura
DESCRIBE carreras;
DESCRIBE libros;
SHOW COLUMNS FROM libros;

-- 6. INSERT: las 8 carreras
INSERT INTO carreras (clave, nombre) VALUES
    ('ISC', 'Ingeniería en Sistemas Computacionales'),
    ('IND', 'Ingeniería Industrial'),
    ('CIV', 'Ingeniería Civil'),
    ('ADM', 'Administración'),
    ('CON', 'Contaduría'),
    ('DER', 'Derecho'),
    ('PSI', 'Psicología'),
    ('ENF', 'Enfermería');

-- 7. INSERT: libros de prueba
INSERT INTO libros (titulo, autor, isbn, ejemplares, correo_registro, carrera_id, tipo, enlace, descripcion)
VALUES ('Cálculo de una variable', 'James Stewart', '9786075228600', 4,
        'biblioteca@universidad.edu.mx', 1, 'fisico', NULL,
        'Libro base de Cálculo Diferencial e Integral.');

INSERT INTO libros (titulo, autor, isbn, ejemplares, correo_registro, carrera_id, tipo, enlace, descripcion)
VALUES ('Fundamentos de bases de datos', 'Abraham Silberschatz', '9788448190330', 1,
        'biblioteca@universidad.edu.mx', 1, 'virtual', 'https://biblioteca.ejemplo.edu.mx/silberschatz',
        'Modelo relacional, SQL y diseño de bases de datos.');

INSERT INTO libros (titulo, autor, isbn, ejemplares, correo_registro, carrera_id, tipo, enlace, descripcion)
VALUES ('Administración', 'Stephen Robbins', '9786073239888', 2,
        'biblioteca@universidad.edu.mx', 4, 'fisico', NULL, NULL);

-- 8. SELECT: distintas consultas
SELECT * FROM libros;
SELECT titulo, autor FROM libros;
SELECT titulo, ejemplares FROM libros WHERE tipo = 'fisico';
SELECT * FROM libros WHERE isbn = '9786075228600';
SELECT COUNT(*) AS total_libros FROM libros;

-- 9. SELECT con JOIN: el nombre de la carrera en lugar del número
SELECT l.titulo, l.autor, c.nombre AS carrera
FROM libros l
INNER JOIN carreras c ON c.id = l.carrera_id
ORDER BY l.titulo;

-- 10. Experimento 3 — modificar desde MySQL (solo datos de prueba)
-- UPDATE libros SET ejemplares = 10 WHERE id = 1;

-- 11. Experimento 4 — eliminar desde MySQL (solo datos de prueba)
-- DELETE FROM libros WHERE id = 3;

-- 12. Experimento 6 — cambiar la estructura
-- ALTER TABLE libros ADD editorial VARCHAR(100) NULL AFTER autor;
-- DESCRIBE libros;
