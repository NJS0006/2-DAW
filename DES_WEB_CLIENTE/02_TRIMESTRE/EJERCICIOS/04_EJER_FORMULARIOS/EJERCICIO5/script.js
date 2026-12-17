
// DELCARAMOS LAS VARIABLES
let campos = document.querySelectorAll("input");

let nombre = campos[0];
let profesion = campos[1];
let btnBorrar = campos[2];

console.log(nombre);
console.log(profesion);
console.log(btnBorrar);

// VALIDACION DE LOS DOS CAMPOS CON TEXTO
function validarCampos() {
    if ((nombre.value != "") && (profesion.value != "")) {
        btnBorrar.disabled = false;
    }
    else {
        btnBorrar.disabled = true;
    }
}

nombre.addEventListener("input", validarCampos);
profesion.addEventListener("input", validarCampos);

// EVENTO DEL BOTON
btnBorrar.addEventListener("click", function () {
    nombre.value = "";
    profesion.value = "";
    btnBorrar.disabled = true;
})