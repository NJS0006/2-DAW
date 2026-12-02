
function ejercicio4() {

    // APARTADO A
    // CREACION DE LA MATRIZ
    let matriz = [[], [], []]; // MATRIZ DE 3X3

    // BUCLES DE INTRODUCCION DE NUMEROS
    for (let i = 0; i < 3; i++) {
        for (let j = 0; j < 3; j++) {
            let numAleatorio = Math.floor(Math.random() * (20 - 2 + 1)) + 2;
            matriz[i][j] = numAleatorio;
        }
    }

    // console.log(matriz);

    // SACAR POR PANTALLA (APARTADO B)
    let sacadaMatriz = ""
    for (let i = 0; i < matriz.length; i++) {
        sacadaMatriz += "\n";
        for (let j = 0; j < matriz.length; j++) {

            // sacadaMatriz += matriz[i][j] + " ";

            // APARTADO B.2
            if (matriz[i][j] < 10) {
                sacadaMatriz += "0" + matriz[i][j] + " ";
            }
            else {
                sacadaMatriz += matriz[i][j] + " ";
            }
        }
    }

    console.log("Original: " + sacadaMatriz);


    // SUMA TOTAL (APARTADO C)
    let sumaTotalMatriz = 0;
    for (let i = 0; i < matriz.length; i++) {
        for (let j = 0; j < matriz.length; j++) {
            sumaTotalMatriz += matriz[i][j];
        }
    }

    console.log(sumaTotalMatriz);


    // CREACION DE COPIA (APARTADO D)
    let copia = [[], [], []];
    let sacadaMatrizCopia = "";
    for (let i = 0; i < matriz.length; i++) {
        sacadaMatrizCopia += "\n";
        for (let j = 0; j < matriz.length; j++) {
            copia[i][j] = matriz[i][j];

            // APARTADO D.2
            // APARTADO B.2
            if (copia[i][j] > 10) {
                copia[i][j] = 9;
            }
            if (copia[i][j] < 10) {
                sacadaMatrizCopia += "0" + copia[i][j] + " ";
            }
            else {
                sacadaMatrizCopia += copia[i][j] + " ";
            }
        }
    }

    console.log("Copia: " + sacadaMatrizCopia);


}