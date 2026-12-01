function ejercicio13() {

    let num1 = parseInt(prompt("Dime un numero cualquiera"));
    let num2 = parseInt(prompt("Dime OTRO numero cualquiera"));

    let menor = 0;
    let mayor = 0;

    if (num1 > num2) {
        mayor = num1;
        menor = num2;
    } else {
        mayor = num2;
        menor = num1;
    }

    
    let array = [];
    for (let i = menor; i <= mayor; i++) {
        array.push(i);
    }

    console.log(array);

}