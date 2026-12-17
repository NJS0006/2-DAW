const form = document.getElementById("registroForm");

function esSoloDigitos(cadena) {
    if (cadena.length === 0) return false;
    for (let i = 0; i < cadena.length; i++) {
        if (cadena[i] < "0" || cadena[i] > "9") {
            return false;
        }
    }
    return true;
}

function contarPalabras(cadena) {
    const partes = cadena.trim().split(" ");
    let palabras = 0;
    for (let i = 0; i < partes.length; i++) {
        if (partes[i] !== "") {
            palabras++;
        }
    }
    return palabras;
}

form.addEventListener("submit", (event) => {
    const dniInput = document.getElementById("dni");
    const nombreInput = document.getElementById("nombre");
    const apellidosInput = document.getElementById("apellidos");
    const fechaInput = document.getElementById("fecha");
    const webInput = document.getElementById("web");
    const passInput = document.getElementById("password");

    const dni = dniInput.value.trim().toUpperCase();
    const nombre = nombreInput.value.trim();
    const apellidos = apellidosInput.value.trim();
    const fecha = fechaInput.value.trim();
    const web = webInput.value.trim();
    const pass = passInput.value;

    // 1. Validar DNI (longitud 9, 8 dígitos + 1 letra)
    const ultimoCharDni = dni.slice(8, 9);
    if (
        dni.length !== 9 ||
        !esSoloDigitos(dni.slice(0, 8)) ||
        ultimoCharDni < "A" ||
        ultimoCharDni > "Z"
    ) {
        alert("El DNI debe tener 8 números y 1 letra (longitud 9).");
        dniInput.focus();
        event.preventDefault();
        return;
    }

    // 2. Validar Nombre (1 o 2 palabras, no vacío)
    const numNombres = contarPalabras(nombre);
    if (numNombres < 1 || numNombres > 2) {
        alert("El campo Nombre debe tener 1 o 2 palabras y no estar vacío.");
        nombreInput.focus();
        event.preventDefault();
        return;
    }

    // 3. Validar Apellidos (1 o 2 palabras, no vacío)
    const numApellidos = contarPalabras(apellidos);
    if (numApellidos < 1 || numApellidos > 2) {
        alert("El campo Apellidos debe tener 1 o 2 palabras y no estar vacío.");
        apellidosInput.focus();
        event.preventDefault();
        return;
    }

    // 4. Validar Fecha de nacimiento (dd/mm/yyyy)
    const partesFecha = fecha.split("/");
    let fechaValida = false;
    if (
        fecha.length === 10 &&
        partesFecha.length === 3 &&
        partesFecha[0].length === 2 && esSoloDigitos(partesFecha[0]) &&
        partesFecha[1].length === 2 && esSoloDigitos(partesFecha[1]) &&
        partesFecha[2].length === 4 && esSoloDigitos(partesFecha[2])
    ) {
        const dia = parseInt(partesFecha[0], 10);
        const mes = parseInt(partesFecha[1], 10);
        const anio = parseInt(partesFecha[2], 10);
        if (dia >= 1 && dia <= 31 && mes >= 1 && mes <= 12 && anio > 1900) {
            fechaValida = true;
        }
    }

    if (!fechaValida) {
        alert("La fecha de nacimiento debe tener el formato válido dd/mm/yyyy.");
        fechaInput.focus();
        event.preventDefault();
        return;
    }

    // 5. Validar Web personal (empieza por https:// y cumple estructura https://www.algo.tresletras)
    let webValida = false;
    if (web.startsWith("https://")) {
        const sinProtocolo = web.slice(8); // Quita "https://"
        const partesDominio = sinProtocolo.split(".");
        if (
            partesDominio.length === 3 &&
            partesDominio[0] === "www" &&
            partesDominio[1].length > 0 &&
            partesDominio[2].length === 3
        ) {
            webValida = true;
        }
    }

    if (!webValida) {
        alert("La web personal debe empezar por https:// y seguir el formato https://www.algo.tresletras");
        webInput.focus();
        event.preventDefault();
        return;
    }

    // 6. Validar Contraseña (entre 8 y 12 caracteres)
    if (pass.length < 8 || pass.length > 12) {
        alert("La contraseña debe tener entre 8 y 12 caracteres.");
        passInput.focus();
        event.preventDefault();
        return;
    }

    // Si todo es correcto, no se llama a event.preventDefault() y redirige a exito.html
});
