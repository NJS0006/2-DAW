<?php
    // TRAEMOS LA CLASE DESDE SU PROPIO FICHERO
    require "personaje.php";

    // CREAMOS LOS OBJETOS CON NEW (LOS DATOS VAN AL CONSTRUCTOR: NOMBRE Y ATAQUE)

    $uncharted = new Personaje("Nathan Drake", 25);
    $TombRider = new Personaje("Lara Croft", 23);

    echo "<h2>BIENVENIDOS JUGADORES</h2>";
    echo $uncharted->nombre . ": vida " . $uncharted->vida . ", ataque " . $uncharted->ataque."<br>";
    echo $TombRider->nombre . ": vida " . $TombRider->vida . ", ataque " . $TombRider->ataque."<br>";

    // CAMBIAR UNA PROPIEDAD: NATHAN DRAKE INHALA MUCHO POLVO
    $uncharted->ataque = 20;
    echo $uncharted->nombre . " a perdido ataque por INhalar mucho humo de expediciones. Su ataque actual es: " . $uncharted->ataque."<br>";

    // CONSTANTE DE CLASE: Operador para acceder a constantes de clase es el `::`
    echo "Todos los combatienes empiezan con " . Personaje::VIDA_MAXIMA . " de vida <br>";

    //LLAMAR A METODOS: Operador `->`
    echo "<h2>A PEGARSE</h2>";
    $turno = 1;
    while($uncharted->EstaVivo() && $TombRider->EstaVivo()){
        echo "<b>Turno " . $turno."</b><br>";
        echo $uncharted->ataque($TombRider) . "(le queda " . $uncharted->vida . ")<br>";

        // YO TENGO MAS TUMBAS
        if($TombRider->EstaVivo()){
            echo $TombRider->ataque($uncharted) . "(le queda " . $uncharted->vida . ") <br>";
        }

        $turno++;
    }

    echo (!$uncharted->EstaVivo()) . "<h3>GANA LA EXPLORADORA Y BUSCA TESOROS: " . $TombRider->nombre . "</h3>" ?? "<h3>GANA EL INCREIBLE LADRON DE GUANTE BLANCO Y MEJOR EXPLORADOR HASTA LA FECHA: " . $TombRider->nombre . "</h3>";