
function ejercicio2() {

    // VARIABLE DE CONTROL DE CANTIDAD
    let numPedidos = 0;
    let suspensos = 0;
    let aprobados = 0;
    let notables = 0;
    let sobresalientes = 0;

    // VARIABLE DE PEDIDA
    let pedNum;
    do {
        pedNum = parseInt(prompt("Dame 10 notas enteras"));

        // CONDICIONES 
        if (pedNum >= 0 && pedNum < 5) {
            suspensos++;
        }
        else if (pedNum >= 5 && pedNum <= 6) {
            aprobados++;
        }
        else if (pedNum >= 7 && pedNum <= 8) {
            notables++;
        }
        else if (pedNum >= 9 && pedNum <= 10) {
            sobresalientes++;
        }
        else{
            console.log("Un alumno no puedo sacar menos de un 0 ni mas de un 10 PAYASO");
        }

        numPedidos++;

    } while (numPedidos < 10);

    console.log("Las notas que has metido se han categorizado así: " + "\n"
        + "Hay " + suspensos + " suspensos" + "\n"
        + "Hay " + aprobados + " aprobados" + "\n"
        + "Hay " + notables + " notables" + "\n"
        + "Hay " + sobresalientes + " sobresalientes" + "\n"
    );

}