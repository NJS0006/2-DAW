<?php
    
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    require "conexion.php";
    // Antes de hacer NADA DE HTML hay que inicializar el inicio de sesion con ["session_start()"] 
    session_start();

    /**
     * ¿QUE HACE / COMO FUNCIONA?
     * 
     *  1. Inicia una sesion nueva O recupera la que ya teniamos
     *  2. Crea/Lee una cookie llamada PHPSESSID en el navegador del usuario
     *  3. Carga en el array $_SESSION los datos que guardamos en el servidor
     *  
     *  IMPORTANTE: Lo pondremos SIEMRE al principio de cada pagina que requiera de los datos de la sesion, y siempre ANTES de cualquier HTML, porque tiene que enviar las cookies PHPSESSID en las cabeceras HTTP y las cabeceras van antes que el HTML.
     * 
     */

    $usuario = "";

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        // CAPTURAMOS LAS VARIABLES
        $usuario = $_POST["usuario"];
        $contraseña = $_POST["contraseña"];

        // ESCAPAMOS LAS COMILLAS
        $usuario_escapado = $_conexion->real_escape_string($usuario);

        // HACEMOS LA CONSULTA
        // AQUI NO ESTAMOS COMPROBANDO SOLO ALGO SINO ESTAMOS SACANDO LA FILA ENTERA DE CADA UNO NO DE LOS USUARIOS
        $consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario_escapado'";

        // METEMOS LA CONSULTA DENTRO DE UNA VARIABLE
        $resultado = $_conexion->query($consulta);

        // COMPROBAMOS QUE NO HAYA FILAS
        if($resultado->num_rows === 0){
            $err_usuario = "El usuario no esta en la base de datos";
        }
        else{
            // fetch_assoc() nos da la fila como array asociativo: fila["usuario], fila["contraseña"]...
            $fila = $resultado->fetch_assoc();

            /***
             * En la base de datos la contraseña esta cifrada con la funcion password_hash().
             * password_verify() devuelve un booleano para comprobar si lo que ha escrito el usuario corresponde a ese hash.
             */

            if(!password_verify($contraseña, $fila["contraseña"])){
                $err_contraseña = "Contraseña es incorrecta";
            }
            else{

                
                // INICIAR SESION ["$_SESSION"] (SOLO FUNCIONA CON UNA INICIO SE SESION)

                /**
                 * $_SESSION es una array asociativo que se guara en el SERVIDOR (no en la URL ni en el navegador).
                 * Sus datos se mantienen de una pagina a otra mientras la sesion está activa
                 * Puede guardar strings, 
                 */
                $_SESSION["usuario"] = $fila["usuario"];
                $_SESSION["admin"] = $fila["admin"];

                // PARA PODER MANDAR AL USUARIO A LA PAGINA DE INDEX DE NUESTRA PAGINA
                header("Location: ../ficheros/index.php");
                exit();
            }
        }

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN.PHP</title>
    <!-- ENLACE CSS DE BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <form action="" method="post">
            <div class="container mt-5"> 
        <!--
        row y justify-content-center: fila centrada con flexbox
        col-md-6 y col-lg-4: Especificar cuantas celdas ocupa el formulario dependiendo del tipo de pantalla
        -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-mg-4">
                <h1 class="text-center mb-4">INICIAR SESIÓN</h1>
                <?php
                    if(isset($_GET["registrado"])){
                ?>
                <div class="alert alert-success">
                    <?php
                        echo "Usuario registrado con exito";
                        }
                    ?>
                </div>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($usuario)?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="text" name="contraseña" class="form-control" value="">
                    </div class="mb-3">
            
                    <input class="btn btn-success w-100" type="submit" value="Inicio de sesion">
                </form>
                <p class="mt-3 text-center">¿No tienes cuenta?</p>
                <a href="registro.php" class="btn btn-outline-dark w-100">¡REGISTRATE!</a>
            </div>
        </div>
    </div>
    </form>
</body>
</html>