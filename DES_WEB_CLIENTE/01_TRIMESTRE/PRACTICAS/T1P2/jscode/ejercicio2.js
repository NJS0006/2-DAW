// Ajusta estos selectores si en tu HTML los botones o el div tienen IDs concretos
const botones = document.querySelectorAll("button");
const btnAnadir = botones[0];
const btnLimpiar = botones[1];
const contenedor = document.getElementById("contenedor");

    btnAnadir.addEventListener("click", function () {
        // 1. Habilitar el botón Limpiar
        btnLimpiar.disabled = false;

        // 2. Pedir el nombre de la imagen; si queda vacío, usar terra.jpg
        let nombreImagen = prompt("Introduce el nombre de la imagen (con extensión):");
        if (nombreImagen === null || nombreImagen.trim() === "") {
            nombreImagen = "terra.jpg";
        } else {
            nombreImagen = nombreImagen.trim();
        }

        // 3. Crear <img>, asignar ruta en img/, añadir clase 'foto' y anexar al contenedor
        const img = document.createElement("img");
        img.src = "img/" + nombreImagen;
        img.alt = nombreImagen;
        img.classList.add("foto");

        contenedor.appendChild(img);
    });

    btnLimpiar.addEventListener("click", function () {
        // Vaciar el contenedor sin eliminar el propio div y sin usar innerHTML
        while (contenedor.firstChild) {
            contenedor.removeChild(contenedor.firstChild);
        }
    });