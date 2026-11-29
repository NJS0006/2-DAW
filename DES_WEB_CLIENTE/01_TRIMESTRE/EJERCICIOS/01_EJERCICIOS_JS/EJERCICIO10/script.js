function darNumeros() {
    let arrayNum = [];

    let numPositivos = 0;
    let numNegativos = 0;
    let sumaNumPositivos = 0;

    for (let i = 0; i < 5; i++) {
        let numPedida = parseInt(prompt("Dame 5 numeros (tanto negativos como positivos)"));
        arrayNum[i] = numPedida;

        if (numPedida > 0) {
            numPositivos++;
            sumaNumPositivos += numPedida;
        }
        else {
            numNegativos++;
        }
    }

    alert("Tus numeros son: " + arrayNum + "\n"
        + "El total de numeros POSITIVOS es: " + numPositivos + "\n"
        + "El total de numeros NEGATIVOS es: " + numNegativos + "\n"
        + "El total de LA SUMA de los numeros POSITIVOS es: " + sumaNumPositivos + "\n"
    );
}