
// CAPTURAMOS LAS VARIABLES
let campo1 = document.getElementById("texto1");
let campo2 = document.getElementById("texto2");
let boton = document.querySelector("button");

// ELEMENTO DE ESCUCHA EN EL BOTON
boton.addEventListener("click", function(){
    campo2.value = campo1.value;
})