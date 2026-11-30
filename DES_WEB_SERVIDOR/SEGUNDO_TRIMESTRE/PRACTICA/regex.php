<?php
/**
 * \d => un dígito (0-9)
 * \D => no dígito
 * \w => carácter alfanumérico (letras y dígitos)
 * \W => no carácter alfanumérico
 * \s => espacio en blanco
 * \S => no espacio en blanco
 * . => lo que sea menos salto de línea
 * + => uno o más
 * * => cero o más
 * ? => cero o uno
 * ^ => empieza por
 * $ => termina por
 * [] => conjunto de caracteres que puede coincidir con uno cualquier de los caracteres dentro del cjto
 * (?=...) => búsqueda anticipada; verifica que la condición de dentro de los paréntesis esté presente en algún lugar de la cadena
 * (... | ... | ...) => define un grupo de opciones; (19|20)
 */

// Detectar si contiene uno o más números
echo "<h3>EJERCICIO 1</h3>";
$cadenaEj1 = "Hola";
if (preg_match("/\d/", $cadenaEj1)) {
    echo "$cadenaEj1 contiene números <br>";
    print_r($matches);
    echo "<br>";
} 
else {
    echo "$cadenaEj1 no contiene números <br>";
}


// Cadena que detecte EXACTAMENTE 5 digitos (tiene o no formato de codigo postal)
echo "<h3>EJERCICIO 2</h2>";
$cadenaEj2 = "12345";
if(preg_match("/\d{5}/", $cadenaEj2)){
    echo ("$cadenaEj2 contiene exactamente 5 numeros <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEj2 no tiene exactamente 5 numeros";
}


// Cadena que empieza por 8 digitos y termina por una sola letra mayuscula
echo "<h3>EJERCICIO 3</h2>";
$cadenaEj3 = "19840101A";
if(preg_match("/^\d{8}[A-Z]$/", $cadenaEj3)){
    echo ("$cadenaEj3 empieza por 8 digitos ni termina por una sola letra mayuscula <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEj3 no empieza por 8 digitos ni termina por una sola letra mayuscula";
}


// Cadena que termina por una letra
echo "<h3>EJERCICIO 4</h2>";
$cadenaEj4 = "Track01B";
if(preg_match("/[A-Za-z]$/", $cadenaEj4)){
    echo ("$cadenaEj4 SI termina por una letra <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEj4 NO termina por una letra";
}


// Cadena de solo numeros
echo "<h3>EJERCICIO 5</h2>";
$cadenaEj5 = "12456789";
if(preg_match("/^\d+$/", $cadenaEj5)){
    echo ("$cadenaEj5 son solo numeros <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEj5 contiene numeros y letras";
}


// Cadena de solo vocales
echo "<h3>EJERCICIO 6</h2>";
$cadenaEj6 = "AeIoU";
if(preg_match("/^[aeiouAEIOU]+$/", $cadenaEj6)){
    echo ("$cadenaEj6 son solo vocales <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEj6 contiene mas que solo vocales";
}

// --------------- //
// /////////////// //
// --------------- //

// Cadena que valide un número de telefono
// Version 2: El telefono debe empezar por el dígito 9,6 o 7
// Version 3: Añadir el prefijo de numero español (+34 123456789)

echo "<h3>EJERCICIO COMPLETO</h2>";
// APARTADO 1
$cadenaEjercicioCompletoAp1 = "692279636";
if(preg_match("/\d{9}$/", $cadenaEjercicioCompletoAp1)){
    echo ("$cadenaEjercicioCompletoAp1 ES un numero de telefono <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEjercicioCompletoAp1 NO ES un numero telefono";
}

// APARTADO 2
$cadenaEjercicioCompletoAp2 = "692279636";
if(preg_match("/^[967]\d{8}$/", $cadenaEjercicioCompletoAp2)){
    echo ("$cadenaEjercicioCompletoAp2 empieza ni por 9 ni por 6 ni por 7 <br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEjercicioCompletoAp2 NO empieza ni por 9 ni por 6 ni por 7 <br>";
}

// APARTADO 3
$cadenaEjercicioCompletoAp3 = "+34 692279636";
if(preg_match("/^\+34 [967]\d{8}$/", $cadenaEjercicioCompletoAp3)){
    echo ("$cadenaEjercicioCompletoAp3 Tiene el prefijo +34<br>");
    print_r($matches);
    echo "<br>";
}
else{
    echo "$cadenaEjercicioCompletoAp3 NO tiene el prefijo +34<br>";
}
?>