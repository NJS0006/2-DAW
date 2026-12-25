## BASES DE DATOS

### BASES DE DATOS RELACIONAL Y DISEÑO DEL ESQUEMA
Una base de datos reacional sirve para almacenar informacion estructurada y evitar dupicarla, repartiendo los datos en tablas relacionadas mediante claves. En los proyectos, el esquema separa entidades con responsabilidades claras: catalogos, entidades principales y usuarios. Las restricciones (`PRIMARY KEY`, `FOREIGN KEY`, `UNIQUE`, `NOT NULL`) garantizan integridad (por ejemplo, que no exista un registro hijo apuntado a una referencia inexistente o que se repitan identificadores unicos). El juego de caracteres `utf8mb4` es clave para guardar tildes, eñes y simbolos sin corrupcion.

<u>PLANTILLA:</u>

```sql
CREATE SCHEMA nombre_bd CHARACTER SET utf8md4 COLLATE utf8mb4_spanish_ci;
USER nombre_db;

CRATE TABLE tabla_padre (
    id_padre INT PRIMARY KEY AUTO_INCREMENT,
    nombre VATCHAR(80) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tabla_hija (
    id_hija INT PRIMARY KEY AUTO_INCREMENT,
    id_padre INT NOT NULL,
    FOREIGN KEY (id_padre) REFERENCES tabla_padre(id_padre)
) ENGINE=InnoDB;
```

EJ:
```sql
-- En un catalogo musical: artistas (1) -> albunes (N) --
CREATE TABLE artistas(
    nombre_artista VARCHAR(60) PRIMARY KEY,
    pais VARCHAR(40);
) ENGINE=InooDB;

CREATE TABLE albumes (
    id_album INT PRIMARYKEY AUTO_INCREMENT,
    titulo VARCHAR(100) NOT NULL,
    nombre_artista VARCHAR(60) NOT NULL,
    FOREIGN KEY (nombre_artista) REFERENCES artista(nombre_artista)
) ENGINE=InnoDB;
```
<br>

---

### CONEXIÓN A LA BASE DE DATOS CON MySQLi
Esto se basa en la creacion de un archivo que centraliza la apertra del canal entre PHP y MySQL mediante el objeto `mysquli`. Activando `mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)` hace que los fallos de la base de datos lancen excepciones en vez de pasar desapercibidos, y `set_charset("utf8mb4)` alinea la codificación de la conexión con la de las tablas.

<u>PLANTILLA:</u>

```php
<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)

    $conexion = new mysqli($host, $user, $pass, $bd);
    $conexion->set_charset('utf8mb4');
?>
```

EJ:
```php
<?php
    $host = 'localhost';
    $user = 'audio_user';
    $pass = 'clave_seguridad';
    $bd = 'estudio_musica';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)
    $conexion = new mysqli($host, $user, $pass, $bd);
    $conexion->set_charset('utf8mb4');
?>
```
<br>

---

### LECTURA DE DATOS Y RENDERIZADO EN TABLAS (`query()` y `fetch_assoc()`)
Para leer registros se envia una sentencia `SELECT` a través de la conexión (`query()`), que devuelve un conjunto de resultados. Con `fetch_assoc()` se recorre fila a fila obteniendo un array asociativo indexado por el nombre de casa columna, ideal para pintar filas en HTML.

<u>PLANTILLA:</u>

```php
require_one '/archivoConexionBD.php';

// CONSULTA A LA BASE DE DATOS
$consultaSQL = "SELECT nombre_col1, nombre_col2 FROM nombre_tabla ORDER BY nombre_col1 ASC";

// HAY QUE TENER EN CUENTA ES QUE LA CONSULTA NO SE ESTA GUARDANDO EN NINGÚN LADO, SOLO ESTA SIENDO CREADA. POR ESO HAY QUE CREAR UNA VARIABLE DE GUARDADO PARA LA CONSULTA
$res = $conexion->query($consultaSQL);

// BUCLE PARA MOSTRAR LAS COLUMNAS
while($fila = $res->fetch_assoc()){
    echo htmlspecialchars($fila['nombre_col1'], ENT_QUOTES, 'UTF-8');
}
```

EJ:

```php
// CONSULTA 
$sql = "SELECT titulo, bpm FROM pistas ORDER BY titulo ASC";
// TRADUCCION -> Selecciona las columnas 'titulo' y 'bpm' de la tabla 'pistas' y ordena los resultados por 'titulo' de forma ascendente (ASC)

// VARIALE DE GUARDADO PARA LA CONSULTA
$res = $conexion->query($sql);

// BUCLE DE MOSTRADO
while ($pista = $res->fetch_assoc()){
    $titulo = htmlspecialchars($pista['titulo'], ENT_QUOTES, 'UTF-8');
    $bpm = (int) $pista['bpm'];
    echo "<li>{$titulo} - {$bpm} BPM </li>";
}
```
<br>

---

### VALIDACION CON EXPRESIONES REGULARES, ESCAPADO E INSERCIÓN
Antes de insertar en la base de datos lo que sea, se valida el formato de CADA CAMPO en servidor(obligatoriedad, longitud, patrones con `preg_match()`) y se guarda la informacion no sensible del formulario (como el usuario o un checkbox) para reintentos. Para evitar romper la sintaxis SQL con comillas se usa escapado.

El "escapado" consiste en «neutralizar» ciertos caracteres especiales de un dato antes de meterlo dentro de una cadena SQL para que el motor de base de datos los trate como texto literal y no como instrucciones o delimitadores de sintaxis.

><br>
>
> EJ ESCAPADO:
>
>```php
>$titulo = "Who's Loving You"; // LLEVA COMILLAS SIMPLES
>$sql = "SELECT * FROM canciones WHERE titulo = '$titulo'";
>// TRADUCCION -> Selecciona todas las columnas (*), de la tabla 'canciones', donde 'titulo' coincida con el valor de la variable $titulo
>```
>
>Al simplificar, la consulta se rompe:
>
>```sql
>SELECT * FROM canciones WHERE titulo = 'Who's Loving You'
>                                           ^ Error de sintaxis
>```
><br>
<br>

<u>PLANTILLA:</u>

```php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $campo = trim($_POST['campo'] ?? '');
    if(!preg_match('/^patron$/', $campo)){
        $error = 'Formato no valido';
    }
}
```

EJ:
```php
$codigoPista = trim($_POST['codigoPista'] ?? "");

if(!preg_match('/^[A-Z]{2,4}-\d{2,4}$/', $codigoPista)){
    $errCodigo = "El formato correcto debe ser del estilo: TRK-01 o NJS-217";
}
```
<br>

---

### GESTIÓN SEGURA DE CONTRASEÑAS (`password_hash()` y `password_varify()`)
Las contraseñas NUNCA se guardan en texto plano: al registrar se genera un "hash" con un <i>salt</i> automatico mediante `password_hash($clave, PASSWORD_DEFAULT)`. Al iniciar sesión se compara la contraseña introducida con el hash almacenado usando `password_verify()`, devolviendo `true` o `false`

> <br>
>
> Por si acaso te preguntabas: 
> <br>
>
> Un hash es el resultado de pasar un dato (por ejemplo, una contraseña) por una función matemática irreversible que lo convierte en una cadena de longitud fija que PARECE aleatoria:
> 
>Si cifraras una contraseña podrías recuperarla con una clave, pero un hash está pensado para que no puedas deshacer el camino y volver a la contraseña original. Cuando haces login, el servidor no «descifra» lo que guardó, sino que vuelve a pasar la contraseña que acabas de escribir por la misma función y comprueba si el resultado coincide.
>
>El problema de un hash a secas es que siempre produce el mismo resultado para la misma entrada, así que si dos usuarios ponen 123456 tendrán el mismo hash en la base de datos. Ahí entra el <i>salt</i>, que es un trozo de texto aleatorio que se genera por cada usuario y se mezcla con su contraseña antes de calcular el hash. Como cada usuario tiene un salt distinto, dos personas con 123456 acaban con hashes completamente diferentes.
> 
> De esta forma NADIE podrá tener la misma contraseña dentro de una base de datos
>
> <br>
<br>

<u>PLANTILLA:</u>

```php
// REGISTRO
$hash = password_hash($contraseñaPlana, PASSWORD_DEFAULT);

// EN ESTE PUNTO LA CONTRASEÑA INTRODUCIDA HA PASADO POR ESA FUNCION MATEMATICA PARA GENERAR ESA CADENA DE CARACTERES ALEATORIOS

// LOGIN
if(password_verify($contraseñaPlana, $hashGuardado)){
    // LAS CREDENCIALES SON CORRECTAS
}
```

EJ:
```php

$hash = password_hash('ILoveYou3000', PASSWORD_DEFAULT);

if(password_verify($_POST['contraseña'] ?? "", hash)){
    echo "Bienvenido señor Stark";
}
```
<br>

---

### SESIONES, CONTROL DE ACCESO Y NAVEGACION (`session_start()`, `$_SESSION` y `header()`)

