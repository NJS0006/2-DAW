const inputDni = document.getElementById("dni");

inputDni.addEventListener("blur", () => {
    const dni = inputDni.value.trim().toUpperCase();
    if (dni === "") return;

    // 1. Comprobar longitud exacta de 9 caracteres (8 números + 1 letra)
    if (dni.length !== 9) {
        alert("El DNI debe tener exactamente 8 números y 1 letra (9 caracteres).");
        return;
    }

    const numeroStr = dni.slice(0, 8);
    const letraIntroducida = dni.slice(8, 9);

    // 2. Comprobar que los 8 primeros caracteres son dígitos sin usar regex
    for (let i = 0; i < numeroStr.length; i++) {
        const char = numeroStr[i];
        if (char < "0" || char > "9") {
            alert("Los primeros 8 caracteres del DNI deben ser números.");
            return;
        }
    }

    // 3. Comprobar que el último carácter es una letra
    if (letraIntroducida < "A" || letraIntroducida > "Z") {
        alert("El último carácter del DNI debe ser una letra.");
        return;
    }

    // 4. Calcular letra oficial según el algoritmo del Ministerio del Interior
    const letrasValidas = "TRWAGMYFPDXBNJZSQVHLCKE";
    const numero = parseInt(numeroStr, 10);
    const letraCorrecta = letrasValidas[numero % 23];

    if (letraIntroducida === letraCorrecta) {
        alert("DNI correcto.");
    } else {
        alert(`Letra incorrecta. Para ese número la letra debería ser ${letraCorrecta}.`);
    }
});
