// =============================================================
//  Sistema de Biblioteca Universitaria — script.js
//  Semana 04 · JavaScript
// =============================================================
//  JavaScript se ejecuta en el NAVEGADOR. Aquí controlo el
//  comportamiento de la página. La presentación sigue en CSS
//  y el procesamiento real sigue en PHP.
// =============================================================

console.log("JavaScript funcionando en el Sistema de Biblioteca");

// ---------- Variables ----------
const LIMITE_DESCRIPCION = 500;
const MIN_EJEMPLARES = 1;
const MAX_EJEMPLARES = 500;
let intentosDeEnvio = 0;          // cuántas veces se intentó enviar el formulario

// ---------- Elementos del DOM que voy a usar ----------
const formulario    = document.getElementById("formRegistro");
const mensaje       = document.getElementById("mensaje");
const campoEnlace   = document.getElementById("campoEnlace");
const radiosTipo    = document.querySelectorAll('input[name="tipo"]');
const descripcion   = document.getElementById("descripcion");
const contador      = document.getElementById("contador");
const btnAyuda      = document.getElementById("btnAyuda");
const ayuda         = document.getElementById("ayuda");
const filtro        = document.getElementById("filtroCatalogo");
const filasCatalogo = document.querySelectorAll("#cuerpoCatalogo tr");
const sinResultados = document.getElementById("sinResultados");


// =============================================================
//  1. Funciones de apoyo
// =============================================================

// Muestra un mensaje dentro de la página (en lugar de alert)
function mostrarMensaje(tipo, titulo, lista) {
    mensaje.className = "mensaje mensaje--" + tipo;   // "error" o "exito"
    mensaje.innerHTML = "";                            // limpio lo anterior

    const h3 = document.createElement("h3");
    h3.textContent = titulo;
    mensaje.appendChild(h3);

    if (lista && lista.length > 0) {
        const ul = document.createElement("ul");
        lista.forEach(function (texto) {
            const li = document.createElement("li");
            li.textContent = texto;
            ul.appendChild(li);
        });
        mensaje.appendChild(ul);
    }

    mensaje.scrollIntoView({ behavior: "smooth", block: "center" });
}

function ocultarMensaje() {
    mensaje.className = "oculto";
    mensaje.innerHTML = "";
}

// Marca un campo en rojo y escribe el error debajo de él
function marcarError(idCampo, texto) {
    const input = document.getElementById(idCampo);
    const contenedor = input.closest(".campo");
    contenedor.classList.add("campo--invalido");

    const aviso = document.createElement("small");
    aviso.className = "aviso-campo";
    aviso.textContent = texto;
    contenedor.appendChild(aviso);
}

// Quita todas las marcas de error del formulario
function limpiarErrores() {
    document.querySelectorAll(".campo--invalido").forEach(function (campo) {
        campo.classList.remove("campo--invalido");
    });
    document.querySelectorAll(".aviso-campo").forEach(function (aviso) {
        aviso.remove();
    });
}

// Devuelve el tipo elegido ("fisico", "virtual" o "")
function tipoSeleccionado() {
    const elegido = document.querySelector('input[name="tipo"]:checked');
    return elegido ? elegido.value : "";
}

// Revisa el ISBN: solo números, 10 o 13 dígitos (se permiten guiones)
function isbnValido(isbn) {
    const limpio = isbn.replace(/[-\s]/g, "");
    return /^\d{10}$|^\d{13}$/.test(limpio);
}

// Revisa el formato básico de un correo
function correoValido(correo) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo);
}


// =============================================================
//  2. Validación del formulario ANTES de enviarlo
// =============================================================
formulario.addEventListener("submit", function (evento) {
    intentosDeEnvio++;
    limpiarErrores();

    const errores = [];

    const titulo     = document.getElementById("titulo").value.trim();
    const autor      = document.getElementById("autor").value.trim();
    const isbn       = document.getElementById("isbn").value.trim();
    const ejemplares = document.getElementById("ejemplares").value.trim();
    const correo     = document.getElementById("correo").value.trim();
    const carrera    = document.getElementById("carrera").value;
    const tipo       = tipoSeleccionado();
    const enlace     = document.getElementById("enlace").value.trim();

    // Título: obligatorio y mínimo 2 caracteres
    if (titulo === "") {
        errores.push("El título es obligatorio.");
        marcarError("titulo", "Escribe el título.");
    } else if (titulo.length < 2) {
        errores.push("El título es demasiado corto.");
        marcarError("titulo", "Mínimo 2 caracteres.");
    }

    // Autor
    if (autor === "") {
        errores.push("El autor es obligatorio.");
        marcarError("autor", "Escribe el autor.");
    }

    // ISBN
    if (isbn === "") {
        errores.push("El ISBN es obligatorio.");
        marcarError("isbn", "Escribe el ISBN.");
    } else if (!isbnValido(isbn)) {
        errores.push("El ISBN debe tener 10 o 13 números.");
        marcarError("isbn", "Solo números: 10 o 13 dígitos.");
    }

    // Ejemplares: número entero dentro del rango
    const numero = Number(ejemplares);
    if (ejemplares === "") {
        errores.push("Indica el número de ejemplares.");
        marcarError("ejemplares", "Campo obligatorio.");
    } else if (!Number.isInteger(numero) || numero < MIN_EJEMPLARES || numero > MAX_EJEMPLARES) {
        errores.push("Los ejemplares deben ser un número entero entre 1 y 500.");
        marcarError("ejemplares", "Entre 1 y 500.");
    }

    // Correo
    if (correo === "") {
        errores.push("El correo es obligatorio.");
        marcarError("correo", "Escribe tu correo.");
    } else if (!correoValido(correo)) {
        errores.push("El correo no tiene un formato válido.");
        marcarError("correo", "Ejemplo: nombre@universidad.edu.mx");
    }

    // Carrera (selección válida)
    if (carrera === "") {
        errores.push("Selecciona una carrera.");
        marcarError("carrera", "Elige una opción.");
    }

    // Tipo
    if (tipo === "") {
        errores.push("Indica si el libro es físico o virtual.");
        const grupo = document.querySelector(".campo--opciones");
        grupo.classList.add("campo--invalido");
    }

    // Regla del proyecto: libro virtual necesita enlace
    if (tipo === "virtual") {
        if (enlace === "") {
            errores.push("Un libro virtual necesita su enlace.");
            marcarError("enlace", "Pega el enlace del libro.");
        } else if (!/^https?:\/\/.+/.test(enlace)) {
            errores.push("El enlace debe empezar con http:// o https://");
            marcarError("enlace", "Enlace no válido.");
        }
    }

    // ¿Hubo errores? → NO se envía el formulario
    if (errores.length > 0) {
        evento.preventDefault();
        mostrarMensaje("error", "⚠️ Revisa los datos antes de enviar", errores);
        console.log("Envío detenido. Intento número " + intentosDeEnvio + ". Errores:", errores);
        return;
    }

    // Sin errores → dejo que el formulario viaje a PHP
    mostrarMensaje("exito", "✔️ Datos correctos, enviando al servidor...");
    console.log("Formulario válido, se envía a procesar.php");
});


// =============================================================
//  3. Mostrar u ocultar el campo "Enlace" según el tipo
// =============================================================
function actualizarCampoEnlace() {
    if (tipoSeleccionado() === "virtual") {
        campoEnlace.classList.remove("oculto");
    } else {
        campoEnlace.classList.add("oculto");
        document.getElementById("enlace").value = "";
    }
}

radiosTipo.forEach(function (radio) {
    radio.addEventListener("change", actualizarCampoEnlace);
});


// =============================================================
//  4. Contador de caracteres de la descripción
// =============================================================
descripcion.addEventListener("input", function () {
    const usados = descripcion.value.length;
    contador.textContent = usados;

    // Cambio de clase cuando se acerca al límite
    if (usados >= LIMITE_DESCRIPCION * 0.9) {
        contador.parentElement.classList.add("contador--limite");
    } else {
        contador.parentElement.classList.remove("contador--limite");
    }
});


// =============================================================
//  5. Botón "Mostrar / Ocultar ayuda"
// =============================================================
btnAyuda.addEventListener("click", function () {
    ayuda.classList.toggle("oculto");
    const visible = !ayuda.classList.contains("oculto");
    btnAyuda.textContent = visible ? "Ocultar ayuda" : "Mostrar ayuda";
});


// =============================================================
//  6. Buscador rápido del catálogo (desafío de la semana)
// =============================================================
filtro.addEventListener("input", function () {
    const texto = filtro.value.toLowerCase().trim();
    let visibles = 0;

    filasCatalogo.forEach(function (fila) {
        const contenido = fila.textContent.toLowerCase();
        if (contenido.includes(texto)) {
            fila.classList.remove("oculto");
            visibles++;
        } else {
            fila.classList.add("oculto");
        }
    });

    sinResultados.classList.toggle("oculto", visibles > 0);
});


// =============================================================
//  7. Al limpiar el formulario, también limpio mensajes y avisos
// =============================================================
formulario.addEventListener("reset", function () {
    // setTimeout: espero a que el navegador termine de limpiar los campos
    setTimeout(function () {
        limpiarErrores();
        ocultarMensaje();
        actualizarCampoEnlace();
        contador.textContent = "0";
    }, 0);
});
