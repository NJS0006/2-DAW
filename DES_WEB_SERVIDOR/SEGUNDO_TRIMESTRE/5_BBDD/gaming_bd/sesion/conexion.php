<?php
    // CREACION DE VARIABLES IMPORTANTES ($_NombreVariable)
    $_host = "localhost";
    $_user = "MEDAC";
    $_pass = "MEDAC";
    $_bd = "gaming_bd";

    // DECIR COMO NOS VA A DEVOLVER LOS ERRORES
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // CONEXION A LA BASE DE DATOS (CREA UNA OBJETO QUE REPRESNETA LA CONEXION) [new mysqli(...)]
    $_conexion = new mysqli($_host, $_user, $_pass, $_bd);


    // PARA QUE LAS TILDES Y LAS EÑES SE LEAN Y SE GUARDEN BIEN, VAMOSA SETEARLAS
    $_conexion->set_charset("utf8mb4");

