
// CAPTURAMOS LAS VARIABLES
let texto = document.getElementById("textoNota");
let div = document.getElementById("muro");

let btn = document.getElementById("btnPublicar");

// EL SCRIPT
btn.addEventListener("click", function () {

    if (texto.value == "") {
        alert("No puedes mandar un mensaje vacio (retrasado)");
    }
    else {
        // CREAMOS EL ELEMENTO
        let divDentro = document.createElement("div");

        // LE ASIGNAMOS EL VALOR QUE HAYA DENTRO DEL TEXTAREA
        divDentro.textContent = texto.value;

        // LE ASIGNAMOS LA CLASE PARA QUE SE DISTINGA
        divDentro.classList.add("publicacion");

        // LO METEMOS DENTRO DEL DIV INICIAL
        div.appendChild(divDentro);

        texto.value = "";
    }

})