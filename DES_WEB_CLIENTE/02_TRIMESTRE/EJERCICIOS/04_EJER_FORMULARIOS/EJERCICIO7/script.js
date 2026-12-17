
// CAPURAMOS LOS ELEMENTOS
let checkbox = document.querySelectorAll("input[type='checkbox']");
let listaPaises = document.getElementById("listaPaises");

// CONDICIONES
for (let i = 0; i < checkbox.length; i++) {
    checkbox[i].addEventListener("change", function () {
        if (checkbox[i].checked) {
            let option = document.createElement("option");
            option.value = checkbox[i].value
            option.textContent = checkbox[i].value
            listaPaises.appendChild(option);
        }
        else {
            for (let j = 0; j < listaPaises.options.length; j++) {
                if (listaPaises.options[j].value == checkbox[i].value) {
                    listaPaises.remove(j);
                }
            }
        }
    });
}