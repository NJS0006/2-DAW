
# BOOTSTRAP, FLEXBOX Y GRID

Flexbox y CSS Grid son sistemas de diseño nativos de CSS para colocar elementos en la pantalla, mientras que Bootstrap es un framework (una caja de herramientas ya lista con clases CSS y componentes JS) que te ahorra escribir estilosdesde cero.
<br>

## BOOTSTRAP
**Bootrstrap es una hoja de estilos (CSS) ya hecha**
Bootstrap es un fichero **CSS** que ya ha escrito otra persona. Nosotros **no esribimos CSS**

Clases que usamos en nuestra base de datos

- *Margen y relleno*
- *Colores*
- *Componentes* 

### **Colocal elementos**
Por defecto se colocan los elementos uno debajo de otro

```
Padre

    ----- hijo 1 -----
    ----- hijo 2 -----
    ----- hijo 3 -----
```

`<div> <h1> <p> <form>` ... cada uno ocupa todo el ancho

**Y si queremos uno al lado del otro?**
```
<div class="d-flex"> <- Padre
    <h1>_</h1>     <- hijo
    <div>_</div>   <- hijo
</div>
```

> Flexbox y grid se componen en el **PADRE** y cambian como se colocan sus **HIJOS**directos

## FLEXBOX
Flexbox ordena elementos en **una sola direccion a la vez** (una fila horinzontal o una coluna vertical). Es ideal para componentes pequeños o barras donde importa repartir espacio y centrar cosas con facilidad.

- **Contenedor (`display: flex`):** El padre que manda sobre como se colocan los hijos
- **Eje pincipal (`justify-content`):** Alinea a lo largo de la direccion principal (por ejemplo, `space-between` para separar extremos)