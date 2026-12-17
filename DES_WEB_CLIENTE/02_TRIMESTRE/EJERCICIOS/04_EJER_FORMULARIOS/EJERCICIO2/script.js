
// CAPTURAMOS LAS VARIABLES
let campo1 = document.getElementById("texto1");
let campo2 = document.getElementById("texto2");

campo1.addEventListener("input", function(){
    campo2.value = campo1.value;
})