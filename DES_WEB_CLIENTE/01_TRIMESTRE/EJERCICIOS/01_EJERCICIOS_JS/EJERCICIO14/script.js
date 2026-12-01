
function ejercicio14() {
    let array = [];
    // CREAMOS UN ARRAY ALEATORIO POR QUE ME DA PEREZA PEDIR NUMEROS
    for (let i = 0; i < 5; i++) {
        let numAleatorio = Math.floor(Math.random() * 100 - 1);
        array.push(numAleatorio);
    }

    // CREAMOS LAS VARIABLES DEL SEGUNDO ARRAY
    // ARRAY 2
    let arraySuma = [];
    // LA VARIABLE QUE CONTENDRÁ ESAS SUMAS
    let sumas = 0;

    for (let i = 0; i < array.length; i++) {
        sumas += array[i];
        arraySuma.push(sumas);
    }

    console.log(array);
    console.log(arraySuma);
}