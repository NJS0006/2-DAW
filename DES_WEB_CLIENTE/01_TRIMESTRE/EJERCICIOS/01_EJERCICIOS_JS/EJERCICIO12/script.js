let array = [];

function ejercicio12() {

var minimo = array[0];

    for (let i = 0; i < 5; i++) {

        array[i] = Math.floor(Math.random() * 100 + 1); // array de numeros aleatorio (que me da perez)

        if (array[i] <= minimo) {
            minimo = array[i];

        }
    }

    
    console.log("El array creo es: " + array);
    console.log("Y el numero mas pequeño de ese array es: " + minimo);

    let nuevoArray = [];
    let eliminado = false;

    for (let j = 0; j < array.length; j++) {
        if ((array[j] === minimo) && !eliminado) {
            eliminado = true;
        }
        else {
            nuevoArray.push(array[j]);
        }
    }

    console.log(nuevoArray);

}
