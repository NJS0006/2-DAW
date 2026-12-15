### `/^\d{9}$/` 
Combrueba si una cadena de texto está formada **EXACTAMENTE** por 9 digitos númercos, sin nada mas antes ni nada más después

### SIGNIFICADO DE CADA PARTE:

- `/ ... / `: Son los delimitadores que indican donde empieza y dónde termina el patrón en PHP
- `^`: Marca el **inicio** de la cadena. Evita que haya letras, espacios o números entre delante
- `\d`: Coincide con cualquier **dígito** del `0` al `9` (equivalente a `[0 - 9]`)
- `{9}`: Indica una **repetición exacta** de 9 veces el elemento anterior (en este caso 9 digitos)
- `$`: Marca el **final** de la cadena. Evita que haya caracteres extra detrás 

<!-- //////////////////// -->
#### 
--- 
<!-- //////////////////// -->

### PARA QUE SIRVE?
Sirve principalmente para **validar formatos numericos de longitud fija** antes de guardar datos en una base de datos o procesarlos. Por ejemplo:

- Teléfonos móviles o fijos de 9 cifras (como los números en España).
- Códigos postales, referencias o identificadores numéricos fijos.
- Códigos internos de catálogo o de inventario.

####
---

### META-CARACTERES BASICOS
![alt text](img\image.png)


### CUANTIFICADORES
![alt text](img\image-1.png)


### ANCLAS: INICIO Y FINAL
![alt text](img\image-2.png)


### CONJUNTO DE CARACTERES `[]`
![alt text](img\image-3.png)


### ALTERNATIVAS Y GRUPOS
![alt text](img\image-4.png)


### BUSQUEDA ANTICIPADA
![alt text](img\image-5.png)


### ESCAPE DE CARACTER ESPECIALES
![alt text](img\image-6.png)

<!-- //////////////////// -->
#### 
--- 
<!-- //////////////////// -->

### FUNCIONES DE PHP
#### `preg_match()` --> ¿cumple el patrón?

Plantilla:
```
preg_match($pattern, $subject, &$matches = null): int|false
```

![alt text](img\image-7.png)

| Parámetro | Descripción |
| :--- | :--- |
| `$pattern` | El patrón (expresión regular) que buscamos |
| `$subject` | La cadena donde se busca |
| `$matches` | Opcional: array con las coincidencias (no lo usaremos) |

### Devuelve

| Valor | Significado |
| :--- | :--- |
| `1` | Si encuentra el patrón |
| `0` | Si NO lo encuentra |
| `false` | Si hay un error |
#### 

**Ejemplo:**

```
// Patrón que vamos a buscar (las barras /.../ delimitan la expresión regular)
$genero = "/Rock/";

// Cadena de texto donde se va a realizar la búsqueda
$cancion = "Rock You Like A Huracane";

// preg_match() devuelve 1 si encuentra el patrón (true en el if) o 0 si no (false)
if (preg_match($genero, $cancion)) {
    echo "¡Es un tema de Rock!"; // Se ejecuta si hay coincidencia
} else {
    echo "No parece Rock."; // Se ejecuta si no hay coincidencia
}
```

> **Nota:** Se detiene en la **primera** coincidencia.

###
---

#### `preg_replace()` --> buscar y sustituir

Plantilla:
```
preg_replace($pattern, $subject, $subject): string
```

![alt text](img\image-8.png)

### Parámetros

| Parámetro | Descripción |
| :--- | :--- |
| `$pattern` | El patrón que buscamos |
| `$replacement` | El texto que pondremos en su lugar | 
|`$subject` | La cadena donde se hace el reemplazo |

### Devuelve

- **`string`:** la cadena ya modificada.

**Ejemplo:** `preg_replace("/a/", "o", "casa")` devuelve `"coso"`.

> **Nota:** Reemplaza **TODAS** las coincidencias, no solo la primera.