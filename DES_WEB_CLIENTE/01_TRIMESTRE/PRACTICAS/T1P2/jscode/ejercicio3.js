function pedirEnteroValido(mensaje) {
    let valor;
    let numero;

    do {
        valor = prompt(mensaje);
        if (valor === null) {
            numero = NaN;
        } else {
            const limpio = valor.trim();
            numero = limpio === "" ? NaN : Number(limpio);
        }
    } while (!Number.isInteger(numero) || numero < 1 || numero > 10);

    return numero;
}

const boton = document.querySelector('nav input[type="button"]');
const divSolucion = document.querySelector(".solucion");

boton.addEventListener("click", function () {
    const filas = pedirEnteroValido("Introduce el número de filas (entero entre 1 y 10):");
    const celdasPorFila = pedirEnteroValido("Introduce el número de celdas por fila (entero entre 1 y 10):");

    const tabla = document.createElement("table");
    tabla.classList.add("tabla");

    for (let i = 1; i <= filas; i++) {
        const tr = document.createElement("tr");

        for (let j = 1; j <= celdasPorFila; j++) {
            const td = document.createElement("td");
            td.textContent = i;
            tr.appendChild(td);
        }

        tabla.appendChild(tr);
    }

    // Se añade a las tablas ya existentes dentro de .solucion
    divSolucion.appendChild(tabla);
});