-- =============================================================
--  Sistema de Biblioteca Universitaria — Base de datos
--  MySQL / MariaDB
-- =============================================================
--  Este archivo crea TODA la base de datos desde cero.
--  ⚠️ Borra la base si ya existe. Úsalo solo para instalar o
--  para reiniciar con datos de demostración.
--
--  Ejecutar:
--    Windows (XAMPP): C:\xampp\mysql\bin\mysql.exe -u root -p < database\biblioteca.sql
--    Ubuntu:          mysql -u root -p < database/biblioteca.sql
--  o abrirlo en phpMyAdmin / MySQL Workbench y ejecutarlo.
-- =============================================================

DROP DATABASE IF EXISTS biblioteca_universitaria;
CREATE DATABASE biblioteca_universitaria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblioteca_universitaria;

-- -------------------------------------------------------------
--  Carreras (8 carreras de prueba)
-- -------------------------------------------------------------
CREATE TABLE carreras (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    clave   VARCHAR(5)   NOT NULL UNIQUE,
    nombre  VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Libros (físicos y virtuales)
--  activo = 0 → baja lógica: el libro deja de mostrarse pero
--  no se borra, para conservar el historial de préstamos.
-- -------------------------------------------------------------
CREATE TABLE libros (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    tipo               ENUM('fisico', 'virtual') NOT NULL,
    titulo             VARCHAR(150) NOT NULL,
    autor              VARCHAR(120) NOT NULL,
    isbn               VARCHAR(13)  NOT NULL UNIQUE,
    editorial          VARCHAR(100) NOT NULL,
    fecha_publicacion  DATE         NOT NULL,
    descripcion        TEXT         NOT NULL,
    carrera_id         INT          NOT NULL,
    enlace             VARCHAR(255) NULL,          -- solo virtuales
    ejemplares         INT          NOT NULL DEFAULT 0, -- solo físicos
    activo             TINYINT(1)   NOT NULL DEFAULT 1,
    creado_en          TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    actualizado_en     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_libros_carrera FOREIGN KEY (carrera_id) REFERENCES carreras(id),
    INDEX idx_libros_carrera (carrera_id),
    INDEX idx_libros_tipo (tipo)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Usuarios del sistema (Semana 07)
--  password_hash guarda el resultado de password_hash() de PHP,
--  NUNCA la contraseña original.
-- -------------------------------------------------------------
CREATE TABLE usuarios (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL,
    usuario        VARCHAR(50)  NOT NULL UNIQUE,
    correo         VARCHAR(150) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    activo         TINYINT(1)   NOT NULL DEFAULT 1,
    creado_en      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  Datos de demostración
--  (los usuarios se crean con database/crear_usuario.php para
--   que la contraseña se convierta en hash desde PHP)
-- -------------------------------------------------------------
INSERT INTO carreras (clave, nombre) VALUES
    ('ISC', 'Ingeniería en Sistemas Computacionales'),
    ('IND', 'Ingeniería Industrial'),
    ('CIV', 'Ingeniería Civil'),
    ('ADM', 'Administración'),
    ('CON', 'Contaduría'),
    ('DER', 'Derecho'),
    ('PSI', 'Psicología'),
    ('ENF', 'Enfermería');

INSERT INTO libros (tipo, titulo, autor, isbn, editorial, fecha_publicacion, descripcion, carrera_id, enlace, ejemplares) VALUES
('fisico',  'Cálculo de una variable', 'James Stewart', '9786075228600', 'Cengage', '2018-01-15', 'Libro base de Cálculo Diferencial e Integral con ejercicios resueltos.', 1, NULL, 4),
('fisico',  'Fundamentos de programación', 'Luis Joyanes Aguilar', '9788448161118', 'McGraw-Hill', '2008-06-01', 'Algoritmos, estructuras de datos y objetos para primer semestre.', 1, NULL, 3),
('virtual', 'Fundamentos de bases de datos', 'Abraham Silberschatz', '9788448190330', 'McGraw-Hill', '2014-03-10', 'Modelo relacional, SQL y diseño de bases de datos.', 1, 'https://biblioteca.ejemplo.edu.mx/virtual/silberschatz-bd', 0),
('fisico',  'Investigación de operaciones', 'Hamdy A. Taha', '9786073207966', 'Pearson', '2012-02-20', 'Programación lineal, redes y teoría de colas.', 2, NULL, 2),
('virtual', 'Ingeniería industrial: métodos y tiempos', 'Benjamin Niebel', '9786071510334', 'McGraw-Hill', '2014-01-05', 'Estudio de métodos, estándares y diseño del trabajo.', 2, 'https://biblioteca.ejemplo.edu.mx/virtual/niebel-metodos', 0),
('fisico',  'Mecánica de materiales', 'Russell C. Hibbeler', '9786073243076', 'Pearson', '2017-05-12', 'Esfuerzo, deformación y diseño de vigas y columnas.', 3, NULL, 3),
('fisico',  'Administración', 'Stephen P. Robbins', '9786073239888', 'Pearson', '2018-08-01', 'Funciones de la administración: planear, organizar, dirigir y controlar.', 4, NULL, 5),
('virtual', 'Contabilidad financiera', 'Gerardo Guajardo', '9786071512123', 'McGraw-Hill', '2014-09-15', 'Ciclo contable, estados financieros y su análisis.', 5, 'https://biblioteca.ejemplo.edu.mx/virtual/guajardo-contabilidad', 0),
('fisico',  'Derecho romano', 'Guillermo F. Margadant', '9789684320123', 'Esfinge', '2001-01-10', 'Instituciones del derecho romano y su influencia en el derecho mexicano.', 6, NULL, 2),
('fisico',  'Psicología del desarrollo', 'Diane E. Papalia', '9786071514226', 'McGraw-Hill', '2017-02-01', 'Desarrollo humano desde la infancia hasta la adultez.', 7, NULL, 3),
('virtual', 'Fundamentos de enfermería', 'Patricia A. Potter', '9788491130475', 'Elsevier', '2019-04-20', 'Bases del cuidado de enfermería y proceso de atención.', 8, 'https://biblioteca.ejemplo.edu.mx/virtual/potter-enfermeria', 0);
