
// CAPTURAMOS LAS VARIABLES
let checkbox = document.querySelectorAll('input[type="checkbox"]');
let boton = document.getElementById("btnMostrar");
let textarea = document.getElementById("resultado");

// FUNCION DE ACTIVACION
boton.addEventListener("click", function () {
    textarea.value = "";
    for (let i = 0; i < checkbox.length; i++) {
        if (checkbox[i].checked) {
            textarea.value += checkbox[i].value + "\n";
        }
    }
})