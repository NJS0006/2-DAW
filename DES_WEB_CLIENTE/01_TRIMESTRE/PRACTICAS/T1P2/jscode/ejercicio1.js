
// CAPTURAS LAS VARIABLES
// BOTONES
let botones = document.querySelectorAll(".botones");

let botonGenerar = botones[0];
let botonComparar = botones[1];

// RESTO
let salida = document.getElementById("salida");
let ladoIzq = document.getElementById("ladoIzq");
let ladoDer = document.getElementById("ladoDer");


let numAleatorioIzq = null;
let numAleatorioDer = null;

botonGenerar.addEventListener("click", function () {
    salida.textContent = "";

    numAleatorioIzq = Math.floor(Math.random() * 50) - 1;
    ladoIzq.textContent = numAleatorioIzq;

    numAleatorioDer = Math.floor(Math.random() * 50) - 1;
    ladoDer.textContent = numAleatorioDer;

    botonComparar.disabled = false;
});

botonComparar.addEventListener("click", function () {
    if (numAleatorioIzq > numAleatorioDer) {
        salida.textContent = numAleatorioIzq;
    } else {
        salida.textContent = numAleatorioDer;
    }
});