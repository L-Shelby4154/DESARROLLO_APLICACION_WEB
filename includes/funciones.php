<?php
// =============================================================
//  includes/funciones.php — Funciones de uso general
// =============================================================

const NOMBRE_SISTEMA    = "Sistema de Biblioteca";
const NOMBRE_BIBLIOTECA = "Biblioteca Central Universitaria";

const TIPOS_LIBRO = [
    "fisico"  => "Físico",
    "virtual" => "Virtual",
];

// Escapa texto para mostrarlo dentro de HTML sin riesgo
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

// Envía al navegador a otra página y detiene el script
function redirigir(string $url): void
{
    header("Location: " . $url);
    exit;
}

// Lista de carreras para los <select>
function obtenerCarreras(PDO $conexion): array
{
    return $conexion->query("SELECT id, clave, nombre FROM carreras ORDER BY nombre")->fetchAll();
}

// -------------------------------------------------------------
//  Mensajes que llegan por la URL (?msg=creado)
//  Solo se aceptan claves conocidas: el texto NUNCA viene del
//  usuario, así no se puede inyectar nada en la página.
// -------------------------------------------------------------
const MENSAJES = [
    "creado"      => ["exito", "✔️ El libro se registró correctamente."],
    "actualizado" => ["exito", "✔️ Los cambios se guardaron correctamente."],
    "eliminado"   => ["exito", "✔️ El libro se dio de baja del catálogo."],
    "no_existe"   => ["error", "⚠️ El libro que buscas no existe o ya fue dado de baja."],
    "invalido"    => ["error", "⚠️ La solicitud no es válida."],
];

function mensajeDeUrl(): ?array
{
    $clave = $_GET["msg"] ?? "";
    return MENSAJES[$clave] ?? null;
}
