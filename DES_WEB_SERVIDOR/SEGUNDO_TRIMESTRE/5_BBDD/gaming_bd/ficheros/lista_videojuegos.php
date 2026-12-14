<?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    require "../sesion/conexion.php";

    // var_dump($_conexion);

    // COMO HACER CONSULTAS CON UNA BASE DE DATOS ("igual que en MYSQL")
    $consulta = "SELECT * FROM videojuegos ORDER BY titulo ASC";
    $res = $_conexion->query($consulta); // HACER LA CONSULTA CON [query($variableConsulta)]
    // EN ESTE CASO "$_conexion" NO SIRVE PARA GUARDAR DATOS, SIRVE PARA HACER LA CONSULTA, POR ESO HAY QUE GUARDAR ESA CONSULTA EN ALGUN SITIO ($res)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTA VIDEOJUEGOS</title>
</head>
<body>
    <table width="100%" border= "2">
        <thead>
            <tr>
                <th>Titulo</th>
                <th>Desarrollo</th>
                <th>Genero</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Nota</th>
                <th>PEGI</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while($fila = $res->fetch_assoc()){ // fetch_assoc recoge la siguiente fila de un resultado de consulta MySQLi y la devuelve como un array ASOCIATIVO, donde todas las claves son los nombres de las columnas, y los valores son los datos de esa fila 
            ?>
            <tr>
                <td><?= $fila["titulo"] ?></td>
                <td><?= $fila["nombre_desarrolladora"] ?></td>
                <td><?= $fila["genero"] ?></td>
                <td><?= $fila["anno_lanzamiento"] ?></td>
                <td><?= $fila["precio"] ?></td>
                <td><?= $fila["nota"] ?></td>
                <td><?= $fila["pegi"] ?></td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>