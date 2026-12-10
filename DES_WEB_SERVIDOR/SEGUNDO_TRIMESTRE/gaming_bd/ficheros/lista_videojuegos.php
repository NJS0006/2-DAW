<?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    require "../sesion/conexion.php";

    var_dump($_conexion);

    // COMO HACER CONSULTAS CON UNA BASE DE DATOS ("igual que en MYSQL")
    $consulta = "SELECT * FROM videojuegos ORDER BY titulo ASC";
    // HACER LA CONSULTA CON [query($variableConsulta)]
    $res = $_conexion->query($consulta); // EN ESTE CASO "$_conexion" NO SIRVE PARA GUARDAR DATOS, SIRVE PARA HACER LA CONSULTA, POR ESO HAY QUE GUARDAR ESA CONSULTA EN ALGUN SITIO.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTA VIDEOJUEGOS</title>
</head>
<body>
    <table>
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
                while($fila = $res->fetch_assoc()){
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