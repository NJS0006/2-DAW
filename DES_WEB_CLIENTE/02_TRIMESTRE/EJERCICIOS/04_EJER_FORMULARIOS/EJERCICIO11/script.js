const selectMarca = document.getElementById("marca");
const selectModelo = document.getElementById("modelo");
const btnComprobar = document.getElementById("btnComprobar");

const modelosPorMarca = {
    Intel: ["HD 3000", "HD 4000", "IRIS 600"],
    AMD: ["RX Series 500", "Vega Series", "RX Series 6000"],
    Nvidia: ["GTX Serie 1000", "GTX Serie 2000", "GTX Serie 3000"]
};

selectMarca.addEventListener("change", () => {
    const marcaElegida = selectMarca.value;
    // Vaciar la segunda lista
    selectModelo.innerHTML = "";

    if (marcaElegida !== "") {
        // Opción por defecto vacía para obligar a elegir modelo
        const opcionDefecto = document.createElement("option");
        opcionDefecto.value = "";
        opcionDefecto.textContent = "-- Selecciona modelo --";
        selectModelo.appendChild(opcionDefecto);

        modelosPorMarca[marcaElegida].forEach(modelo => {
            const option = document.createElement("option");
            option.value = modelo;
            option.textContent = modelo;
            selectModelo.appendChild(option);
        });
    }
});

btnComprobar.addEventListener("click", () => {
    if (selectMarca.value !== "" && selectModelo.value !== "") {
        alert(`Selección correcta: ${selectMarca.value} - ${selectModelo.value}`);
    } else {
        alert("Debes seleccionar una opción en ambas listas desplegables.");
    }
});
