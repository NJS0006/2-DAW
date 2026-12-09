# MAQUETACIÓN GRID

La maquetación gris es un sistema de diseño en **dos dimensiones** pensado para organizar elementos dentro de una pagina web con precisión.

A diferencia de Flexbox, que suele trabajar en una sola dimension, con Grid puedes controlar tanto el eje horizontal como el vertical al mismo tiempo.

---

#### `grid-template-colum` --> Esta propiedad define el numero de columnas en el grid. 
Ademas puede definir el ancho de cada columna. El valor que se le da a esta propiedad es una lista de valores separados donde cada valor define el ancho de la columna. 

EJ:
```
.grid-container{
    background-color: bisque;
    display: grid;
    height: 500px;

    grid-template-columns: repeat(3, auto);
}
```

<br>

> `repeat(num_veces, valor_repetir)`: Sirve para poder repetir lo mismo un x num de veces (duh) 


#### `grid-template-rows` --> Esta propiedad define el numero de filas en el grid. 
Ademas puede definir el ancho de cada filas. El valor que se le da a esta propiedad es una lista de valores separados donde cada valor define el ancho de la fila.

EJ:
```
.grid-container{
    background-color: bisque;
    display: grid;
    height: 500px;

    grid-template-rows: auto min-content auto auto;
}
```
