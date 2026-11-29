// FUNCION
function ejercicio11() {
    // CREAMOS EL ARRAY
    let arrayEj11 = [];

    // VARIABLES DE AVERIGUACION (NO SE)
    let mayor = 0;
    let posicion = [];
    let NumVeces = 0;
    let arrayPosiciones = [];

    // HACEMOS EL BUCLE CON LAS PEDIDAS Y GUARDADAS
    for (let i = 0; i < 10; i++) {
        let num = parseInt(prompt("Dame 10 numeros para hacer cosas con ellos ;)"));

        arrayEj11[i] = num;

        if (arrayEj11[i] > mayor) {
            mayor = arrayEj11[i];
            posicion = [i];
        }


        for (let j = 0; j < 10; j++) {
            if (arrayEj11[i] == mayor) {
                NumVeces++;
                arrayPosiciones.push[i];
            }
        }
    }


    console.log("array total: " + arrayEj11);
    console.log(arrayEj11);

    console.log("Numero mayor: " + mayor);
    console.log("Primera posicion: " + posicion);
    console.log("Numero de veces que ha salido: " + NumVeces);
    console.log("Numero de posiciones: " + arrayPosiciones);


}