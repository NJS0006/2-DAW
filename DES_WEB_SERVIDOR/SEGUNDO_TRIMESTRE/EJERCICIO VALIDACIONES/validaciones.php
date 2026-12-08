<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJERCICIO VALIDACIONES</title>
    <link rel="stylesheet" href="estilos.css">

    <?php
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
    require "recursos/depurar.php"; 
    // "REQUIRE" ES UNA INSTRUCCION DEL LENGUAJE QUE SIRVE PARA INSERTAR Y EJECUTAR EL CONTENIDO DE OTRO ARCHIVO PHP DENTRO DEL ARCHIVO ACTUAL
    ?>

</head>
<body>
    
    <!-- /////////// -->
    <!-- EJERCICIO 1 -->
    <!-- /////////// -->
    
    <!-- SE PONE PRIMERO EL PHP PARA LA PARTE DE VALIDACION -->
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["EjerciciosValidacion"]) && $_POST["EjerciciosValidacion"] == "ej1"){
                
                // CREACION DE VARIABLES TEMPORALES
                $tmp_matricula = "";
                $tmp_codPostal = "";
                $matricula = "";
                $codigoPostal = "";

                // RECOGIDA DE VARIABLES TEMPORALES
                $tmp_matricula = trim($_POST["matricula"] ?? "");
                $tmp_codPostal = trim($_POST["codPostal"] ?? "");

                //VALIDACION DE DATOS
                // MATRICULA
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_matricula == ""){
                    $err_matricula = "La matricula debe de ser obligatoria";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // QUITAMOS ESPACIOS Y GUIONES Y LO PASAMOS TODO A MAYUSCULAS
                    $Matriculalimpia = strtoupper(trim($matricula));
                    $Matriculalimpia = preg_replace('/[\s-]+/', ' ', $Matriculalimpia);

                    // COMPROBACION DE LONGITUD
                    if(preg_match("/[0-9]{4}\s?[BCDFGHJKLMNPRSTVWXYZ]{3}$/", $tmp_matricula)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $matricula = $tmp_matricula;
                    }else{
                        $err_matricula = "Formato no válido: 4 números y 3 consonantes (sin vocales, Ñ ni Q)";
                    }
                }

                // CODIGO POSTAL
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_codPostal == ""){
                    $err_codigoPostal = "El CODIGO POSTAL debe de ser obligatoria";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // COMPROBACION CON PATRON DE VALIDACION
                    if(preg_match('/^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/', $tmp_codPostal)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $codigoPostal = $tmp_codPostal;
                    }else{
                        $err_matricula = "La matriucla introducida no concuerda con la sintaxis de una matricula normal <br> La matricula debe ser: 4 numeros de 0-9, y 3 letras (SIN VOCALES NI 'Ñ' NI 'Q')";
                    }
                }

            }
        }
    ?>

    <form action="" method="post">
        <input type="hidden" name="EjerciciosValidacion" value="ej1">
        <label>Matricula: </label>
        <input type="text" name="matricula" value="<?= htmlspecialchars($tmp_matricula ?? '') ?>">
        <?php
            if (!empty($err_matricula)) {
                echo "<span class='error'>" . htmlspecialchars($err_matricula) . "</span>";
            }
        ?>
<br><br>
        <label>Codigo Postal: </label> 
        <input type="text" name="codPostal" value="<?= htmlspecialchars($tmp_codPostal ?? '') ?>"> 
        <?php
            if(!empty($err_codigoPostal)){
                echo "<span class='error'>" . htmlspecialchars($err_codigoPostal) . "</span>";
            }
        ?>
<br><br>
        <input type="submit" value="ENVIAR EJERCICIO 1">
<br><br>
    </form>



    <!-- /////////// -->
    <!-- EJERCICIO 2 -->
    <!-- /////////// -->

    <!-- SE PONE PRIMERO EL PHP PARA LA PARTE DE VALIDACION -->
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["EjerciciosValidacion"]) && $_POST["EjerciciosValidacion"] == "ej2"){
                
                // CREACION DE VARIABLES TEMPORALES
                $tmp_telefono = "";
                $tmp_dni = "";
                $telefono = "";
                $DNI = "";

                // RECOGIDA DE VARIABLES TEMPORALES
                $tmp_telefono = trim($_POST["telefono"] ?? "");
                $tmp_dni = trim($_POST["dni"] ?? "");

                //VALIDACION DE DATOS
                // TELEFONO
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_telefono == ""){
                    $err_telefono = "El telefono debe de ser obligatorio";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // QUITAMOS ESPACIOS Y GUIONES Y LO PASAMOS TODO A MAYUSCULAS
                    $telefonoLimpio = strtoupper(trim($tmp_telefono));
                    $telefonoLimpio = preg_replace('/[\s-]+/', ' ', $tmp_telefono);

                    // COMPROBACION DE LONGITUD
                    if(preg_match("/^[967]\d{8}$/", $tmp_telefono)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $telefono = $tmp_telefono;
                    }else{
                        $err_telefono = "Formato no válido: El numero de telefono debe de tener 9 numeros, y debe empezar por 6, 7 o 9";
                    }
                }

                // DNI
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_dni == ""){
                    $err_dni = "El DNI debe de ser obligatorio";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // COMPROBACION CON PATRON DE VALIDACION
                    if(preg_match("/^\d{8}[A-Z]$/", $tmp_dni)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $DNI = $tmp_dni;
                    }else{
                        $err_dni = "El DNI introducido no es correcto, se compone de 8 NUMEROS y una letra MAYUSCULA al final";
                    }
                }

            }
        }
    ?>

    <form action="" method="post">
        <input type="hidden" name="EjerciciosValidacion" value="ej2">
        <label>Telefono: </label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($tmp_telefono ?? '') ?>">
        <?php
            if (!empty($err_telefono)) {
                echo "<span class='error'>" . htmlspecialchars($err_telefono) . "</span>";
            }
        ?>
<br><br>
        <label>DNI: </label> 
        <input type="text" name="dni" value="<?= htmlspecialchars($tmp_dni ?? '') ?>"> 
        <?php
            if(!empty($err_dni)){
                echo "<span class='error'>" . htmlspecialchars($err_dni) . "</span>"; // PARA PODER SACAR EL MENSAJE SI HAY UN ERROR
            }
        ?>
<br><br>
        <input type="submit" value="ENVIAR EJERCICIO 2">
<br><br>
    </form>



    <!-- /////////// -->
    <!-- EJERCICIO 3 -->
    <!-- /////////// -->

        <!-- SE PONE PRIMERO EL PHP PARA LA PARTE DE VALIDACION -->
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["EjerciciosValidacion"]) && $_POST["EjerciciosValidacion"] == "ej3"){
                
                // CREACION DE VARIABLES TEMPORALES
                $tmp_nombre = "";
                $tmp_iban = "";
                $nombre = "";
                $IBAN = "";

                // RECOGIDA DE VARIABLES TEMPORALES
                $tmp_nombre = trim($_POST["nombreCompleto"] ?? "");
                $tmp_iban = trim($_POST["iban"] ?? "");

                //VALIDACION DE DATOS
                // NOMBRE COMPLETO
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_nombre == ""){
                    $err_nombre = "El nombre debe de ser OBLIGATORIO";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // QUITAMOS ESPACIOS Y GUIONES Y LO PASAMOS TODO A MAYUSCULAS
                    $nombreLimpo = strtoupper(trim($tmp_nombre));
                    $nombreLimpo = preg_replace('/[\s-]+/', ' ', $tmp_nombre);

                    // COMPROBACION DE LONGITUD
                    if(preg_match("/^(?=.{2,60}$)[A-Za-z]+(?: [A-Za-z]+)*$/", $tmp_nombre)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $nombre = $tmp_nombre;
                    }else{
                        $err_nombre = "Formato no válido: El numero de telefono debe de tener 9 numeros, y debe empezar por 6, 7 o 9";
                    }
                }

                // IBAN
                // NIVEL 1: COMPROBAR QUE NO ESTÉ VACIA
                if($tmp_iban == ""){
                    $err_iban = "El IBAN debe de ser obligatorio";
                }else{
                    // NIVEL 2: VALIDAR LA CADENA
                    // COMPROBACION CON PATRON DE VALIDACION
                    if(preg_match("/^ES[0-9]{22}$/", $tmp_iban)){
                        // ASIGNACION DE VARIABLE DEFINITIVA
                        $DNI = $tmp_iban;
                    }else{
                        $err_iban = "El IBAN introducido no es correcto, se compone de 22 dijitos y debe empezar por 'ES'";
                    }
                }

            }
        }
    ?>

    <form action="" method="post">
        <input type="hidden" name="EjerciciosValidacion" value="ej3">
        <label>Nombre Completo: </label>
        <input type="text" name="nombreCompleto" value="<?= htmlspecialchars($tmp_nombre ?? '') ?>">
        <?php
            if (!empty($err_nombre)) {
                echo "<span class='error'>" . htmlspecialchars($err_nombre) . "</span>";
            }
        ?>
<br><br>
        <label>IBAN: </label> 
        <input type="text" name="iban" value="<?= htmlspecialchars($tmp_iban ?? '') ?>"> 
        <?php
            if(!empty($err_iban)){
                echo "<span class='error'>" . htmlspecialchars($err_iban) . "</span>"; // PARA PODER SACAR EL MENSAJE SI HAY UN ERROR
            }
        ?>
<br><br>
        <input type="submit" value="ENVIAR EJERCICIO 3">
<br><br>
    </form>


    <!-- EJERCICIOS CON ARRAYS DE ERRORES -->


    <!-- /////////// -->
    <!-- EJERCICIO 4 -->
    <!-- /////////// -->

    <?php
        // INICIALIZAMOS LAS VARIABLES
        $nombreUsuario = "";
        $emailUsuario = "";
        $contraseñaUsuario = "";
        $contraseña2Usuario = "";

        // ARRAY DE ERRORES
        $erroresEj4 = [];

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["EjerciciosValidacion"]) && $_POST["EjerciciosValidacion"] == "ej4"){

                // COGEMOS LAS VARIABLES Y LES QUITAMOS ESPACIOS EXTERNOS
                $nombreUsuario = trim($_POST["nombreUsuario"] ?? "");
                $emailUsuario = trim($_POST["emailUsuario"] ?? "");
                $contraseñaUsuario = $_POST["contraseñaUsuario"] ?? "";
                $contraseña2Usuario = $_POST["contraseña2Usuario"] ?? "";

                // COMPROBACIONES
                // NOMBRE
                if($nombreUsuario == ""){
                    $erroresEj4[] = "El nombre es OBLIGATORIO";
                }
                elseif(!preg_match("/^[a-z][a-z0-9_]{3,19}$/", $nombreUsuario)){ //Si NO cumple nada de esto (tu tambien eres tonto Nico)
                    $erroresEj4[] = "El nombre de usuario debe empezar por minúscula y tener entre 4 y 20 caracteres (minúsculas, números o '_') ";
                }

                // EMAIL
                if($emailUsuario == ""){
                    $erroresEj4[] = "El email es OBLIGATORIO";
                }
                elseif (filter_var($emailUsuario, FILTER_VALIDATE_EMAIL) === false){
                    $erroresEj4[] = "El email introducido no es correcto, debe tener el formato de email tradicional 'algo@algo.algo'";
                }

                // CONTRASEÑA
                if($contraseñaUsuario == ""){
                    $erroresEj4[] = "La contraseña es OBLIGATORIA";
                }
                elseif(!preg_match("/^(?=.{8,})(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[@$!%*?&]).+$/", $contraseñaUsuario)){
                    $erroresEj4[] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial (@$!%*?&). Los espacios cuentan";
                }

                // CONTRASEÑA 2
                if($contraseña2Usuario !== $contraseñaUsuario){
                    $erroresEj4[] = "Las contraseñas deben coincidir";
                }


                // MOSTRAR LOS ERRORES QUE HAN SALIDO
                if(count($erroresEj4) == 0){
                    echo "<p class='bien'> Usuario " . htmlspecialchars($nombreUsuario) . " registrado con el correo " . htmlspecialchars($emailUsuario) . "</p>";
                }
                else{
                    ?>
                    <ul class="error">
                        <?php
                            foreach($erroresEj4 as $error){
                                echo "$error" . "<br>";
                            }
                        ?>
                    </ul>
                <?php
                }
            }
        }
    ?>

    <form action="" method="post">
        <input type="hidden" name="EjerciciosValidacion" value="ej4">

        <label>Usuario: </label>
        <input type="text" name="nombreUsuario">
<br><br>
        <label>Email: </label>
        <input type="email" name="emailUsuario">
<br><br>
        <label>Contraseña: </label>
        <input type="password" name="contraseñaUsuario">
<br><br>
        <label>Repetir Contraseña: </label>
        <input type="password" name="contraseña2Usuario">
<br><br>
        <input type="submit" value="ENVIAR EJERCICIO 4">
    </form>
</body>
</html>