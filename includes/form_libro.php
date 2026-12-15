<?php
// =============================================================
//  includes/form_libro.php — Formulario de libro (alta y edición)
// =============================================================
//  Lo usan crear.php y editar.php para no repetir el HTML.
//  Variables que necesita:
//    $d         → valores actuales de los campos
//    $errores   → errores por campo
//    $carreras  → lista de carreras
//    $accion    → a dónde se envía el formulario
//    $textoBoton
// =============================================================

// Devuelve la clase de error si el campo tiene error
function claseCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? "campo campo--invalido" : "campo";
}

// Escribe el aviso de error debajo del campo
function avisoCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? '<small class="aviso-campo">' . e($errores[$campo]) . '</small>' : "";
}
?>
<form action="<?= e($accion) ?>" method="POST" class="formulario" id="formLibro" novalidate>

    <fieldset class="<?= isset($errores["tipo"]) ? "campo campo--opciones campo--invalido" : "campo campo--opciones" ?>">
        <legend>Tipo de libro <span class="obligatorio">*</span></legend>
        <?php foreach (TIPOS_LIBRO as $clave => $nombre) { ?>
            <label class="opcion">
                <input type="radio" name="tipo" value="<?= $clave ?>" <?= $d["tipo"] === $clave ? "checked" : "" ?>>
                <?= $nombre ?>
            </label>
        <?php } ?>
    </fieldset>
    <?= avisoCampo($errores, "tipo") ?>

    <div class="fila">
        <div class="<?= claseCampo($errores, "titulo") ?>">
            <label for="titulo">Nombre del libro <span class="obligatorio">*</span></label>
            <input type="text" id="titulo" name="titulo" maxlength="150" value="<?= e($d["titulo"]) ?>">
            <?= avisoCampo($errores, "titulo") ?>
        </div>
        <div class="<?= claseCampo($errores, "autor") ?>">
            <label for="autor">Autor <span class="obligatorio">*</span></label>
            <input type="text" id="autor" name="autor" maxlength="120" value="<?= e($d["autor"]) ?>">
            <?= avisoCampo($errores, "autor") ?>
        </div>
    </div>

    <div class="fila">
        <div class="<?= claseCampo($errores, "isbn") ?>">
            <label for="isbn">ISBN (10 o 13 dígitos) <span class="obligatorio">*</span></label>
            <input type="text" id="isbn" name="isbn" maxlength="17" inputmode="numeric" value="<?= e($d["isbn"]) ?>">
            <?= avisoCampo($errores, "isbn") ?>
        </div>
        <div class="<?= claseCampo($errores, "editorial") ?>">
            <label for="editorial">Editorial <span class="obligatorio">*</span></label>
            <input type="text" id="editorial" name="editorial" maxlength="100" value="<?= e($d["editorial"]) ?>">
            <?= avisoCampo($errores, "editorial") ?>
        </div>
    </div>

    <div class="fila">
        <div class="<?= claseCampo($errores, "fecha_publicacion") ?>">
            <label for="fecha_publicacion">Fecha de publicación <span class="obligatorio">*</span></label>
            <input type="date" id="fecha_publicacion" name="fecha_publicacion" max="<?= date("Y-m-d") ?>" value="<?= e($d["fecha_publicacion"]) ?>">
            <?= avisoCampo($errores, "fecha_publicacion") ?>
        </div>
        <div class="<?= claseCampo($errores, "carrera_id") ?>">
            <label for="carrera_id">Carrera <span class="obligatorio">*</span></label>
            <select id="carrera_id" name="carrera_id">
                <option value="">Selecciona una carrera</option>
                <?php foreach ($carreras as $carrera) { ?>
                    <option value="<?= (int) $carrera["id"] ?>" <?= (string) $d["carrera_id"] === (string) $carrera["id"] ? "selected" : "" ?>>
                        <?= e($carrera["nombre"]) ?>
                    </option>
                <?php } ?>
            </select>
            <?= avisoCampo($errores, "carrera_id") ?>
        </div>
    </div>

    <!-- Solo libros físicos -->
    <div class="<?= claseCampo($errores, "ejemplares") ?> solo-fisico">
        <label for="ejemplares">Número de ejemplares <span class="obligatorio">*</span></label>
        <input type="number" id="ejemplares" name="ejemplares" min="1" max="500" value="<?= e($d["ejemplares"]) ?>">
        <?= avisoCampo($errores, "ejemplares") ?>
    </div>

    <!-- Solo libros virtuales -->
    <div class="<?= claseCampo($errores, "enlace") ?> solo-virtual">
        <label for="enlace">Enlace del libro <span class="obligatorio">*</span></label>
        <input type="url" id="enlace" name="enlace" maxlength="255" placeholder="https://..." value="<?= e($d["enlace"]) ?>">
        <small class="texto-suave">Solo libros que la universidad tenga derecho a compartir.</small>
        <?= avisoCampo($errores, "enlace") ?>
    </div>

    <div class="<?= claseCampo($errores, "descripcion") ?>">
        <label for="descripcion">Descripción / reseña corta <span class="obligatorio">*</span></label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="500"><?= e($d["descripcion"]) ?></textarea>
        <small class="contador"><span id="contador"><?= mb_strlen((string) $d["descripcion"]) ?></span> / 500 caracteres</small>
        <?= avisoCampo($errores, "descripcion") ?>
    </div>

    <div class="acciones">
        <a href="listar.php" class="boton boton--claro">Cancelar</a>
        <button type="submit" class="boton"><?= e($textoBoton) ?></button>
    </div>
</form>
