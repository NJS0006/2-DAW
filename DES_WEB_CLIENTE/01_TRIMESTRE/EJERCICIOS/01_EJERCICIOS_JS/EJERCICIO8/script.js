let arrayNum = [];

function ejercicio8() {
    for (let i = 0; i < 10; i++) {
        arrayNum[i] = Math.floor(Math.random() * 50 - 1 + 1);
    }
    console.log(arrayNum);

    let num = parseInt(prompt("Dime un numero"));

    if (arrayNum.includes(num)) {
        alert("Tu numero SI está en el array" + "\n"
            + "El array es: " + arrayNum
        );
    }
    else {
        alert("Tu numero NO está en el array" + "\n"
            + "El array es: " + arrayNum
        );
    }
}