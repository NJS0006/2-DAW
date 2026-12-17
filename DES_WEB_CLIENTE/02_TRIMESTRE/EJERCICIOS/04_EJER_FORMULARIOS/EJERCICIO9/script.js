const escenario = document.getElementById("escenario");
const radiosColor = document.querySelectorAll('input[name="colorRadio"]');
const selectColor = document.getElementById("selectColor");

radiosColor.forEach((radio) => {
    radio.addEventListener("change", () => {
        if (radio.checked) {
            escenario.style.backgroundColor = radio.value;
        }
    });
});

selectColor.addEventListener("change", () => {
    if (selectColor.value !== "") {
        escenario.style.backgroundColor = selectColor.value;
    }
});
