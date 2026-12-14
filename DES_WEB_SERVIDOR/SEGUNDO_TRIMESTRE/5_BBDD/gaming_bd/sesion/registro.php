<?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    require "conexion.php";

    /***
     *USUARIO -> OBLIGATORIO 3-20 caracteres
     * 
     *CONTRASEÑA [
        * OBLIGATORIO
        *  De 4-8 caracteres
        *  Al menos UNA mayuscula
        *  Puede contener caracteres alfanumericos y caracteres especiales, pero NO salos de linea
     * ]
     *
     *REPETIR CONTRASEÑA -> OBLIGATORIO EXACTAMENTE la misma que contraseña
     *
     *FORMULARIO[
        * OBLIGATORIO
        *  El nombre de usuario debe de guardarse para el siguiente intento de registro, pero NO LA CONTRASEÑA NI REPETIR CONTRASEÑA.
        * Si se marca el "ser admin" debe quedarse cmarcado para el siguiente intento de registro.
     * ] 
     */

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

    <?php
    
        // INICIALIZAMOS LAS VARIABLES
        $usuario = "";
        $contraseña = "";
        $repetirContraseña = "";
        $admin = "";

        // ARRAY DE ERRORES
        $arrayErrores = [];

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            $usuario = trim($_POST["usuario"] ?? "");
            $contraseña = trim($_POST["contraseña"] ?? "");
            $repetirContraseña = ($_POST["repetir"] ?? "");
            $admin = ($_POST["admin"] ?? "");

            // COMPROBACIONES
            // USUARIO
            if($usuario == ""){
                $arrayErrores[] = "El nombre de usuario es OBLIGATORIO";
            }
            elseif (!preg_match("/^\w{3,20}$/", $usuario)){
                $arrayErrores[] = "El nombre de usuario debe ser entre 3 y 20 caracteres";
            }
            else{
                /**
                 * 
                 * real_escape_string() --> "escapa" las comillas: si alguien escribe [D'Or] lo convierte en [D\ 'Or] para que no rompa la consulta
                 */
                $usuario_escapado = $_conexion->real_escape_string($usuario);

                // SIEMPRE QUE METAMOS UNA VARIABLE DE TIPO [STRING] EN UNA CONSULTA, HAY QUE PONERLA ENTRE COMILLAS SIMPLES
                $consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario_escapado'";

                $resultado = $_conexion->query($consulta);

                // COMPROBAMOS QUE EL NOMBRE DE USUARIO YA ESTÁ DENTRO DE LA BASE DE DATOS
                if($res->num_row > 0){
                    $arrayErrores[] = "Ese nombre de usuario ya existe CRACK";
                }
            }

            // CONTRASEÑA
            if($contraseña == ""){
                $arrayErrores[] = "La contraseña es OBLIGATORIA";
            }
            elseif (!preg_match("/^(?=.[A-Z])(?=.[a-z]).{4,8}$/", $usuario)){
                $arrayErrores[] = "La contraseña debe tener entre 4-8 caracteres, al menos UNA mayuscula, PUEDE tener ";
            }

            if(isset($usuario, $contraseña, $repetirContraseña)){

                $contraseña_cifrada = password_hash($contraseña, PASSWORD_DEFAULT);
                
                $consulta = "INSERT INTO usuarios (usuario, contraseña, admin) VALUE ('$usuario_escapado', '$contraseña_cifrada', $admin)";
                
                $_conexion->query($consulta);

                // Funcion para mandar a alguien a la pagina una vez se termine el login y el usuario se haya registrado en la base de datos.
                header("Location: login.php?registrado=1");
                
                // Se pone el exit para que se pare el codigo una vez que se le mande al cliente a la otra pagina
                exit(); 

            }
        }
    ?>

    <div class="container mt-5"> 
        <!--
        row y justify-content-center: fila centrada con flexbox
        col-md-6 y col-lg-4: Especificar cuantas celdas ocupa el formulario dependiendo del tipo de pantalla
        -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-mg-4">
                <h1 class="text-center mb-4">CREAR CUENTA</h1>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="text" name="contraseña" class="form-control" value="">
                    </div class="mb-3">
                    <div class="mb-3">
                        <label class="form-label">Repetir Contraseña</label>
                        <input type="text" name="repetir" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="admin" class="form-check-input" value="">
                        <label class="form-label">¿Eres admin?</label>
                    </div>
                    <input class="btn btn-success w-100" type="submit" value="Registrate">
                </form>
                <p class="mt-3 text-center">¿Ya tienes cuenta?</p>
                <a href="login.php" class="btn btn-outline-dark w-100">Iniciar sesión</a>
            </div>
        </div>
    </div>
    <!-- ENLACE JS BOOTSTRAP -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
</body>
</html>