
// CAPTURAMOS LAS VARIABLES
// PRIMER CONVERSOR
let dolares = document.getElementById("dolares");
let EuroResultado = document.getElementById("eurosResultado");
let btnDollarEuro = document.getElementById("btnDollarToEuro");

// SEGUNDO CONVERSOR
let euros = document.getElementById("euros");
let dollarResultado = document.getElementById("dolaresResultado");
let btnEuroDollar = document.getElementById("btnEuroToDollar");

// EVENTO BTN $ - €
btnDollarEuro.addEventListener("click", function () {
    if (isNaN(dolares.value)) {
        alert("El numero de dolares no es correcto");
    }
    else {
        EuroResultado.value = dolares.value * 0.83;
    }
})

// EVENTO BTN € - $
btnEuroDollar.addEventListener("click", function () {
    if (isNaN(euros.value)) {
        alert("El numero de dolares no es correcto");
    }
    else {
        dollarResultado.value = euros.value / 0.83;
    }
})