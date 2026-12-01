
function ejercicio16() {
    let frase = prompt("Dame una frase y te cuento las vocales");

    let contA = 0;
    let contE = 0;
    let contI = 0;
    let contO = 0;
    let contU = 0;

    for (let i = 0; i < frase.length; i++) {
        let letra = frase[i];

        if (letra === "a") {
            contA++;
        }
        else if (letra === "e") {
            contE++;
        }
        else if (letra === "i") {
            contI++;
        }
        else if (letra === "o") {
            contO++;
        }
        else if (letra === "u") {
            contU++;
        }
    }

    console.log(frase);
    console.log(contA);
    console.log(contE);
    console.log(contI);
    console.log(contO);
    console.log(contU);
}