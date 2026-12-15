<?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    // Antes de hacer NADA DE HTML hay que inicializar el inicio de sesion con ["session_start()"] 
    session_start();

    // Un titulo que ponga "Bienvenido <nombre_usuario> (poner ADMIN en caso en el que se lo sea)"
    // Un enlace para ir a lista_videojuegos.php
    // Otro para ir a logout.php
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- ENLACE CSS DE BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container text-center mt-5">
        <h1>METACRITIC</h1>
        <p class="lead">Bienvenido <?= $_SESSION["usuario"] ?>
        <?php
        if($_SESSION["admin"] == 1){
        ?>
            <span class="badge bg-warning text-dark">ADMIN</span>
        <?php
        }
        ?>
        </p>

        <div class="d-grid gap-3 col-md-6 mx-auto mt-4">
            <a href="lista_videojuegos.php">CATALOGO DE VIDEOJUEGOS</a>
            <a href="../sesion/logout.php">CERRAR SESION</a>
        </div>
    </div>
</body>
</html>