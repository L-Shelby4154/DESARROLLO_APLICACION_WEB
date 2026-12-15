<?php
// =============================================================
//  datos.php — Datos compartidos del sistema
// =============================================================
//  Aquí guardo la información que usan varios archivos,
//  para no escribirla dos veces. index.php y procesar.php
//  la cargan con require.
// =============================================================

$nombreBiblioteca = "Biblioteca Central Universitaria";

// Las 8 carreras de prueba. Cada libro pertenece a una.
// La "clave" (izquierda) es lo que viaja en el formulario;
// el "valor" (derecha) es lo que ve el usuario.
$carreras = [
    "ISC" => "Ingeniería en Sistemas Computacionales",
    "IND" => "Ingeniería Industrial",
    "CIV" => "Ingeniería Civil",
    "ADM" => "Administración",
    "CON" => "Contaduría",
    "DER" => "Derecho",
    "PSI" => "Psicología",
    "ENF" => "Enfermería",
];

// Tipos de libro permitidos
$tiposLibro = [
    "fisico"  => "Físico",
    "virtual" => "Virtual",
];

// Libros de ejemplo para mostrar en la tabla.
// (Todavía no hay base de datos; en la Semana 05 vendrán de MySQL.)
$librosEjemplo = [
    ["titulo" => "Cálculo de una variable", "autor" => "James Stewart",   "isbn" => "9786075228600", "carrera" => "ISC", "tipo" => "fisico",  "disponibles" => 4],
    ["titulo" => "Fundamentos de bases de datos", "autor" => "Silberschatz", "isbn" => "9788448190330", "carrera" => "ISC", "tipo" => "virtual", "disponibles" => 0],
    ["titulo" => "Administración", "autor" => "Stephen Robbins",           "isbn" => "9786073239888", "carrera" => "ADM", "tipo" => "fisico",  "disponibles" => 2],
    ["titulo" => "Mecánica de materiales", "autor" => "R. C. Hibbeler",     "isbn" => "9786073243076", "carrera" => "CIV", "tipo" => "fisico",  "disponibles" => 0],
    ["titulo" => "Psicología del desarrollo", "autor" => "Diane Papalia",   "isbn" => "9786071514226", "carrera" => "PSI", "tipo" => "virtual", "disponibles" => 0],
];
