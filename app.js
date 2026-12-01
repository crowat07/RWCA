const formulario = document.getElementById("formulario-contacto");
const nombreInput = document.getElementById("nombre");
const telefonoInput = document.getElementById("telefono");
const mensajeInput = document.getElementById("mensaje");
const contadorMensaje = document.getElementById("contador-mensaje");
const alerta = document.getElementById("alerta-respuesta");
const btnEnviar = document.getElementById("btn-enviar");

// Contador de caracteres
mensajeInput.addEventListener("input", function () {
    contadorMensaje.textContent = `${this.value.length} / 500 caracteres`;
});

// Reiniciar contador y ocultar alerta al limpiar formulario
formulario.addEventListener("reset", function () {
    contadorMensaje.textContent = "0 / 500 caracteres";
    alerta.classList.add("hidden");
});

function mostrarAlerta(texto, esExito) {
    alerta.textContent = texto;
    alerta.classList.remove(
        "hidden",
        "bg-green-100", "text-green-800", "border", "border-green-300",
        "bg-red-100", "text-red-800", "border-red-300"
    );

    if (esExito) {
        alerta.classList.add("bg-green-100", "text-green-800", "border", "border-green-300");
    } else {
        alerta.classList.add("bg-red-100", "text-red-800", "border", "border-red-300");
    }
}

formulario.addEventListener("submit", async function (evento) {
    evento.preventDefault();

    // Evitar envíos con solo espacios en blanco
    if (nombreInput.value.trim() === "" || mensajeInput.value.trim() === "") {
        mostrarAlerta("El nombre y el mensaje no pueden estar vacíos.", false);
        return;
    }

    // Validar formato del teléfono solo si el usuario escribió algo
    const telefonoValor = telefonoInput.value.trim();
    if (telefonoValor !== "" && !/^[0-9+\-\s()]{6,30}$/.test(telefonoValor)) {
        mostrarAlerta("Ingresa un número de teléfono válido (solo números, +, -, paréntesis o espacios).", false);
        return;
    }

    btnEnviar.disabled = true;
    btnEnviar.textContent = "Enviando...";

    const datos = new FormData(formulario);

    try {
        const respuesta = await fetch("guardar.php", {
            method: "POST",
            body: datos
        });

        const resultado = await respuesta.json();

        if (resultado.exito) {
            formulario.reset();
            mostrarAlerta(resultado.mensaje, true);
        } else {
            mostrarAlerta(resultado.mensaje, false);
        }
    } catch (error) {
        mostrarAlerta("No se pudo conectar con el servidor.", false);
    } finally {
        btnEnviar.disabled = false;
        btnEnviar.textContent = "Enviar mensaje";
    }
});