
function ejercicio15() {

    // PEDIDA DE NUMEROS
    let x = parseInt(prompt("Dame un numero entero positivo"));
    let y = parseInt(prompt("Dame OTRO numero entero positivo"));

    // CREACION DEL ARRAY Y VARIABLE
    let array = [];
    // CONDICION DE NEGATIVO
    if (x < 0 || y < 0) {
        console.log("te llevas un array vacio por gracioso");
    }
    else {
        for (let i = 1; i <= y; i++) {
            array.push(x * i);
        }
    }

    console.log(array);

}