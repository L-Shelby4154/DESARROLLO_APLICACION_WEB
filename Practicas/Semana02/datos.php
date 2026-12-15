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
