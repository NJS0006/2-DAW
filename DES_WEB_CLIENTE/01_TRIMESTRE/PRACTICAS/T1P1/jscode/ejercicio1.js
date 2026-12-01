function ejercicio1() {

    // DECLARAMOS LA VARIABLE FUERA PARA TENERLA DESPUES
    let num;

    // HACEMOS EL BUCLE PARA QUE SE REPITA SI SE METE ALGO QUE NO ES
    do {
        num = parseInt(prompt("Dime un numero entero positivo"));
    } while (num <= 0 || isNaN(num));

    if (((num >= 10000) && (num <= 99999)) && ((num % 2) == 0)) {
        console.log("Tu numero es un numero MEDAC");
    }
    else {
        console.log("Tu numero NO es un numero MEDAC");
    }
}