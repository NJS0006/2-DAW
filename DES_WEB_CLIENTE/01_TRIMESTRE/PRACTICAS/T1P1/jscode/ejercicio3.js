
function ejercicio3() {

    // APARTADO A

    // VARIABLE DE PEDIDA
    let numPedida;

    // CREACION DEL ARRAY
    let array = [];
    // BUCLE PEDIDA
    do {
        numPedida = parseInt(prompt("Voy a seguir piendote numeros hasta que me des uno NEGATIVO"));

        if (numPedida > 0) {
            array.push(numPedida);
        }

    } while (numPedida >= 0);

    // APARTADO B
    // SACADA POR PANTALLA
    let salida = "";
    for (let i = 0; i < array.length; i++) {
        salida += array[i] + " ";
    }

    console.log(salida);

    // APARTADO C
    let suma = 0;
    for (let i = 0; i < array.length; i++) {
        suma += array[i];
    }

    console.log(suma);
    
}