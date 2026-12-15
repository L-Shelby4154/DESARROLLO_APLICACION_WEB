// =============================================================
//  Sistema de Biblioteca Universitaria — js/script.js
// =============================================================
//  Comportamiento general del sistema. Cada bloque revisa si
//  el elemento existe, porque no todas las páginas lo tienen.
//  Las validaciones de aquí son de COMODIDAD: la validación
//  que realmente protege está en PHP (includes/libros.php).
// =============================================================

// ---------- Formulario de libro (crear / editar) ----------
const formLibro = document.getElementById("formLibro");

if (formLibro) {
    const radiosTipo  = formLibro.querySelectorAll('input[name="tipo"]');
    const descripcion = document.getElementById("descripcion");
    const contador    = document.getElementById("contador");

    function tipoSeleccionado() {
        const elegido = formLibro.querySelector('input[name="tipo"]:checked');
        return elegido ? elegido.value : "";
    }

    // Muestra los campos según el tipo: ejemplares (físico) o enlace (virtual)
    function actualizarCamposPorTipo() {
        const tipo = tipoSeleccionado();
        formLibro.querySelectorAll(".solo-fisico").forEach(function (campo) {
            campo.classList.toggle("oculto", tipo !== "fisico");
        });
        formLibro.querySelectorAll(".solo-virtual").forEach(function (campo) {
            campo.classList.toggle("oculto", tipo !== "virtual");
        });
    }

    radiosTipo.forEach(function (radio) {
        radio.addEventListener("change", actualizarCamposPorTipo);
    });
    actualizarCamposPorTipo();   // al cargar (por ejemplo, al editar)

    // Contador de caracteres
    if (descripcion && contador) {
        descripcion.addEventListener("input", function () {
            contador.textContent = descripcion.value.length;
            contador.parentElement.classList.toggle("contador--limite", descripcion.value.length >= 450);
        });
    }

    // Marca un campo con error
    function marcarError(idCampo, texto) {
        const input = document.getElementById(idCampo);
        const contenedor = input.closest(".campo");
        contenedor.classList.add("campo--invalido");
        const aviso = document.createElement("small");
        aviso.className = "aviso-campo aviso-js";
        aviso.textContent = texto;
        contenedor.appendChild(aviso);
    }

    function limpiarErrores() {
        formLibro.querySelectorAll(".campo--invalido").forEach(function (c) { c.classList.remove("campo--invalido"); });
        formLibro.querySelectorAll(".aviso-campo").forEach(function (a) { a.remove(); });
    }

    // Validación antes de enviar
    formLibro.addEventListener("submit", function (evento) {
        limpiarErrores();
        let hayErrores = false;
        const valor = function (id) { return document.getElementById(id).value.trim(); };
        const tipo  = tipoSeleccionado();

        if (tipo === "") {
            formLibro.querySelector(".campo--opciones").classList.add("campo--invalido");
            hayErrores = true;
        }
        if (valor("titulo").length < 2)            { marcarError("titulo", "Escribe el nombre del libro."); hayErrores = true; }
        if (valor("autor") === "")                 { marcarError("autor", "Escribe el autor."); hayErrores = true; }
        if (!/^(\d{10}|\d{13})$/.test(valor("isbn").replace(/[-\s]/g, ""))) {
            marcarError("isbn", "El ISBN debe tener 10 o 13 números."); hayErrores = true;
        }
        if (valor("editorial") === "")             { marcarError("editorial", "Escribe la editorial."); hayErrores = true; }
        if (valor("fecha_publicacion") === "")     { marcarError("fecha_publicacion", "Elige la fecha."); hayErrores = true; }
        if (valor("carrera_id") === "")            { marcarError("carrera_id", "Elige una carrera."); hayErrores = true; }
        if (valor("descripcion") === "")           { marcarError("descripcion", "Escribe una reseña corta."); hayErrores = true; }

        if (tipo === "fisico") {
            const n = Number(valor("ejemplares"));
            if (!Number.isInteger(n) || n < 1 || n > 500) {
                marcarError("ejemplares", "Entre 1 y 500 ejemplares."); hayErrores = true;
            }
        }
        if (tipo === "virtual" && !/^https?:\/\/.+/i.test(valor("enlace"))) {
            marcarError("enlace", "Pega un enlace que empiece con http:// o https://"); hayErrores = true;
        }

        if (hayErrores) {
            evento.preventDefault();
            const primero = formLibro.querySelector(".campo--invalido");
            if (primero) primero.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    });
}

// ---------- Confirmación antes de eliminar ----------
document.querySelectorAll(".form-eliminar").forEach(function (form) {
    form.addEventListener("submit", function (evento) {
        const titulo = form.dataset.titulo || "este libro";
        if (!confirm("¿Seguro que quieres dar de baja \"" + titulo + "\"?\nDejará de aparecer en el catálogo.")) {
            evento.preventDefault();   // el usuario canceló: no se envía nada
        }
    });
});
