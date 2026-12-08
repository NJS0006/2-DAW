## 1. Base de Maquetación y Regla de Oro (Padre vs. Hijos)

* **Modelo de cajas previo:** Usa siempre `* { box-sizing: border-box; margin: 0; padding: 0; }` para que `padding` y `border` no sumen tamaño extra al `width`/`height`.

* **El PADRE (`display: flex`)** decide la **dirección**, los **saltos de línea** y la **alineación global** de sus hijos directos.

* **Los HIJOS (ítems flex)** deciden su **tamaño/proporción**, su **orden** y si **rompen la alineación individualmente**.

* **Flexbox Anidado:** Un hijo flex puede llevar también `display: flex` para organizar lo que tiene dentro (ej. una tarjeta en `column` dentro de un catálogo en `row`).

### Tabla de Ejes

| Dirección (`flex-direction`) | Eje Principal (`justify-content`, `flex`, `gap`) | Eje Secundario (`align-items`, `align-content`, `align-self`) | 
| ----- | ----- | ----- | 
| **`row`** *(defecto)* / `row-reverse` | **HORIZONTAL** (Izq $\leftrightarrow$ Der) | **VERTICAL** (Arriba $\updownarrow$ Abajo) | 
| **`column`** / `column-reverse` | **VERTICAL** (Arriba $\updownarrow$ Abajo) | **HORIZONTAL** (Izq $\leftrightarrow$ Der) | 

> **Notas clave de ejes y cascada:**
>
> * Si cambias a `flex-direction: column`, recuerda que los ejes se invierten: `justify-content` pasa a mover en **vertical** (el padre necesitará altura, ej. `height: 100vh`) y `align-items` en **horizontal**.
>
> * Con valores `-reverse` (`row-reverse`, `column-reverse`), se invierten `flex-start` y `flex-end` del eje principal.
>
> * **Orden de `@media (max-width: ...)`:** Pon siempre el ancho mayor arriba (ej. `900px`) y el menor abajo (ej. `600px`) para que la cascada no pise los estilos de móvil.

## 2. Propiedades del PADRE (Contenedor Flex)

Se escriben **siempre** en el selector que tiene `display: flex`.

| Propiedad | Valores clave | ¿Qué hace y qué eje afecta? | 
| ----- | ----- | ----- | 
| **`display`** | `flex` | Activa Flexbox sobre los hijos directos. | 
| **`flex-direction`** | `row` *(defecto)* | `row-reverse` | `column` | `column-reverse` | Define el **Eje Principal** (fila o columna) y el sentido de los hijos. | 
| **`flex-wrap`** | `nowrap` *(defecto)* | `wrap` | `wrap-reverse` | `nowrap` aplasta todo en 1 línea. `wrap` respeta tamaños y **salta de línea** en el eje principal cuando falta espacio. | 
| **`flex-flow`** | `<direction> <wrap>` *(ej: `row wrap`)* | Atajo de `flex-direction` + `flex-wrap`. | 
| **`gap`** | `10px` | `10px 20px` *(fila columna)* | Separación interna entre hijos (sin márgenes en los bordes exteriores). | 
| **`justify-content`** | `flex-start` *(defecto)* | `flex-end` | `center` | `space-between` | `space-around` | `space-evenly` | Reparte y alinea los hijos a lo largo del **EJE PRINCIPAL**. | 
| **`align-items`** | `stretch` *(defecto)* | `flex-start` | `flex-end` | `center` | `baseline` | Alinea los hijos dentro de su línea en el **EJE SECUNDARIO**. *(Con `stretch`, igualan altura/anchura si no tienen medida fija).* | 
| **`align-content`** | `stretch` *(defecto)* | `flex-start` | `flex-end` | `center` | `space-between` | `space-around` | `space-evenly` | Alinea **varias líneas** entre sí en el **EJE SECUNDARIO** *(solo tiene efecto si hay `flex-wrap: wrap` y más de una línea).* | 

> **Ojo con las alineaciones:** `justify-content` y `align-items` van **siempre en el padre**, nunca en el hijo. Además, si metes una imagen dentro de un contenedor flex y se estira/deforma, cambia el `align-items` del padre de `stretch` (por defecto) a `flex-start` o `center`.

## 3. Propiedades de los HIJOS (Ítems Flex)

Se escriben en los elementos que están **dentro** del contenedor `display: flex`.

| Propiedad | Valores clave | ¿Qué hace? | 
| ----- | ----- | ----- | 
| **`flex-grow`** | `0` *(defecto)* | `1`, `2`, `3`... | Factor de crecimiento en el **Eje Principal** cuando **sobra** espacio (`0` = no crece; `1` = reparte el espacio libre). | 
| **`flex-shrink`** | `1` *(defecto)* | `0`, `2`, `3`... | Factor de reducción en el **Eje Principal** cuando **falta** espacio (`0` = **no se encoge**, clave para imágenes/iconos). | 
| **`flex-basis`** | `auto` *(defecto)* | `200px` | `30%` | Tamaño inicial en el **Eje Principal** antes de crecer/encogerse (equivale a `width` en `row` y a `height` en `column`). | 
| **`flex`** *(Atajo)* | `grow shrink basis` *(ej: `flex: 1`)* | `flex: 1` equivale a `1 1 0%` (reparte todo el espacio en proporciones exactas, ej. `flex: 1` y `flex: 4` = relación 1:4). | 
| **`align-self`** | `auto` | `flex-start` | `flex-end` | `center` | `stretch` | `baseline` | Sobrescribe el `align-items` del padre **solo para este hijo** en el **EJE SECUNDARIO**. | 
| **`order`** | `0` *(defecto)* | `-1`, `1`, `2`... | Cambia el orden visual sin tocar el HTML (se ordenan de menor a mayor). | 
| **`margin: auto`** | `margin-left: auto` | `margin-top: auto` | Truco extra: en un hijo flex, absorbe todo el espacio libre en esa dirección y empuja el elemento al extremo opuesto. | 

> **Notas importantes en hijos flex:**
>
> * Si no quieres que una imagen o icono se aplaste cuando falta espacio, ponle **`flex-shrink: 0`**.
>
> * Para alinear un único hijo distinto a sus hermanos, usa **`align-self`** en ese hijo (no `align-items`).
>
> * **Propiedades anuladas en hijos flex:** `float`, `clear`, `vertical-align` y `column-*` no tienen efecto.

## 4. Los 3 Patrones Más Comunes en Examen

### 1. Centrado Total (Horizontal + Vertical)

```css
.padre {
    display: flex;
    justify-content: center; /* Eje principal */
    align-items: center;     /* Eje secundario */
    height: 300px;           /* Imprescindible para centrar en vertical */
}
```

### 2. Barra de Navegación / Cabecera (`space-between` o `margin-left: auto`)

```css
/* Opción A: Logo a la izquierda y menú a la derecha */
.cabecera {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Opción B: Todos los enlaces a la izquierda excepto el último */
nav ul { display: flex; gap: 15px; }
nav li:last-child { margin-left: auto; }
```

### 3. Columnas / Tarjetas de Igual Altura con Botón Abajo (Flex Anidado)

```css
/* Padre en fila */
.contenedor-tarjetas {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

/* Hijo en columna (por defecto alinea elementos a igual altura gracias a stretch) */
.tarjeta {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* El texto central crece y empuja el botón/footer al fondo */
.tarjeta .texto {
    flex: 1;
}
```