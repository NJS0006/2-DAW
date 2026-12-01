
function ejercicio4() {
    // APARTADO A (CREACION)
    // CREACION DE LA MATRIZ
    let matriz = [[], [], []];

    // LLENAR LA MATRIZ
    for (let i = 0; i < 3; i++) {
        for (let j = 0; j < 3; j++) {
            let numAle = Math.floor(Math.random() * (20 - 2 + 1)) + 2;
            matriz[i][j] = numAle;
        }
    }

    // --------------- //

    // APARTADO B (SACADA CON 0)
    let salidaMatriz = "";
    for (let i = 0; i < 3; i++) {
        salidaMatriz += "\n";
        for (let j = 0; j < 3; j++) {

            if (matriz[i][j] < 10) {
                salidaMatriz += "0" + matriz[i][j] + " ";
            } else {
                salidaMatriz += matriz[i][j] + " ";
            }

        }
    }

    console.log("La matriz completa es: " + salidaMatriz);

    // --------------- //

    // APARTADO C (SUMA)
    let sumaMatriz = 0;
    for (let i = 0; i < 3; i++) {
        for (let j = 0; j < 3; j++) {
            sumaMatriz += matriz[i][j];
        }
    }

    console.log("La suma total de la matriz es: " + sumaMatriz);

    // --------------- //

    // APARTADO D (COPIA)
    // ARRAY COPIA
    let copia = [[], [], []];

    // VARIABLE DE SACADO
    let sacadoMatrizCopia = "";

    // BUCLE DE COPIADO
    for (let i = 0; i < 3; i++) {
        sacadoMatrizCopia += "\n";
        for (let j = 0; j < 3; j++) {
            copia = matriz;
            if (copia[i][j] > 10) {
                copia[i][j] = 9;
            }

            if (copia[i][j] < 10) {
                sacadoMatrizCopia += "0" + copia[i][j] + " ";
            } else {
                sacadoMatrizCopia += copia[i][j] + " ";
            }
        }
    }

    console.log("Esta es la matriz sacada, pero sustituyendo los MAYORES de 10 por 9:" + sacadoMatrizCopia);

}