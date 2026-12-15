<?php
// =============================================================
//  Sistema de Biblioteca Universitaria — Semana 01
//  Primera página dinámica con PHP + HTML
// =============================================================
//  Todo lo que está dentro de las etiquetas de PHP lo ejecuta el SERVIDOR.
//  El navegador nunca ve estas líneas: solo recibe el HTML
//  que PHP genera como resultado.
// =============================================================

// ---------- Variables de texto (string) ----------
$nombreBiblioteca = "Biblioteca Central Universitaria";
$responsable      = "Coordinación de Biblioteca";

// ---------- Variables numéricas enteras (int) ----------
$librosFisicos   = 120;   // libros que están en los estantes
$librosVirtuales = 45;    // libros digitales con enlace
$librosPrestados = 18;    // libros físicos que están prestados ahora
$carreras        = 8;     // carreras que tienen sección en la biblioteca

// ---------- Variable decimal (float) ----------
$diasPrestamo = 7.5;      // días promedio que dura un préstamo

// ---------- Variable booleana (bool) ----------
$sistemaActivo = true;    // ¿la biblioteca está dando servicio?

// ---------- Operaciones ----------
// Suma: total de libros del catálogo
$totalLibros = $librosFisicos + $librosVirtuales;

// Resta: libros físicos que se pueden prestar hoy
$librosDisponibles = $librosFisicos - $librosPrestados;

// Multiplicación: si cada carrera recibe 5 libros nuevos al semestre
$librosNuevosSemestre = $carreras * 5;

// División: promedio de libros por carrera
$promedioPorCarrera = $totalLibros / $carreras;

// Porcentaje de libros virtuales dentro del catálogo
$porcentajeVirtual = ($librosVirtuales / $totalLibros) * 100;

// Texto que depende de la variable booleana
$estadoServicio = $sistemaActivo ? "En servicio" : "Fuera de servicio";

// Fecha del servidor (cambia cada día sin tocar el código)
$fechaConsulta = date("d/m/Y");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombreBiblioteca; ?> — Panel inicial</title>
</head>
<body>

    <!-- ===== SECCIÓN A: contenido ESTÁTICO (escrito directamente en HTML) ===== -->
    <header>
        <h1>📚 Sistema de Biblioteca Universitaria</h1>
        <p>Primera versión del sistema. Aquí se consultará el catálogo de libros físicos y virtuales
           organizados por carrera.</p>
    </header>

    <hr>

    <!-- ===== SECCIÓN B: contenido DINÁMICO (generado por PHP) ===== -->
    <main>
        <h2>Resumen de la <?php echo $nombreBiblioteca; ?></h2>

        <p><strong>Responsable:</strong> <?php echo $responsable; ?></p>
        <p><strong>Estado del servicio:</strong> <?php echo $estadoServicio; ?></p>
        <p><strong>Fecha de consulta:</strong> <?php echo $fechaConsulta; ?></p>

        <h3>Catálogo</h3>
        <table border="1" cellpadding="6">
            <tr>
                <th>Concepto</th>
                <th>Cantidad</th>
                <th>Operación</th>
            </tr>
            <tr>
                <td>Libros físicos</td>
                <td><?php echo $librosFisicos; ?></td>
                <td>Dato</td>
            </tr>
            <tr>
                <td>Libros virtuales</td>
                <td><?php echo $librosVirtuales; ?></td>
                <td>Dato</td>
            </tr>
            <tr>
                <td><strong>Total de libros</strong></td>
                <td><strong><?php echo $totalLibros; ?></strong></td>
                <td>físicos + virtuales</td>
            </tr>
            <tr>
                <td>Libros físicos disponibles</td>
                <td><?php echo $librosDisponibles; ?></td>
                <td>físicos − prestados</td>
            </tr>
            <tr>
                <td>Libros nuevos por semestre</td>
                <td><?php echo $librosNuevosSemestre; ?></td>
                <td>carreras × 5</td>
            </tr>
            <tr>
                <td>Promedio de libros por carrera</td>
                <td><?php echo round($promedioPorCarrera, 2); ?></td>
                <td>total ÷ carreras</td>
            </tr>
            <tr>
                <td>Porcentaje de libros virtuales</td>
                <td><?php echo round($porcentajeVirtual, 1) . " %"; ?></td>
                <td>(virtuales ÷ total) × 100</td>
            </tr>
        </table>

        <h3>Datos del préstamo</h3>
        <p>
            <?php
            // Concatenación: unimos texto y variables con el punto (.)
            echo "Un préstamo dura en promedio " . $diasPrestamo . " días y hoy hay "
                 . $librosPrestados . " libros prestados.";
            ?>
        </p>
    </main>

    <hr>

    <footer>
        <p>Proyecto integrador — Desarrollo de Aplicaciones Web · Semana 01</p>
    </footer>

</body>
</html>
