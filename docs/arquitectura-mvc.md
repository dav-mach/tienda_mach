# Arquitectura MVC manual (sin framework)

Este proyecto organiza el código en tres capas: **Modelo**, **Vista** y
**Controlador**, implementadas a mano en PHP puro (sin Laravel). El objetivo
es razonar la arquitectura antes de apoyarse en un framework.

## Mapeo carpeta ⇄ capa

| Capa            | Carpeta / archivo                          | Responsabilidad                                                                 |
|------------------|---------------------------------------------|----------------------------------------------------------------------------------|
| **Modelo**       | `app/Modelos/*.php`                         | Clases de dominio: `Producto`, `Categoria`, `Usuario`, `Carrito`. Reglas de negocio (ej: `hayStockDisponible()`, `calcularSubtotal()`). |
| **Modelo (datos)** | `app/Datos/RepositorioDatos.php`          | Clase con métodos estáticos que arma datos en memoria (arrays de objetos). El día que haya base de datos, solo se reescribe el cuerpo de sus métodos. |
| **Vista**        | `app/Vistas/**/*.php`                       | Solo HTML + PHP mínimo para recorrer datos (`foreach`, `echo`). No calcula ni accede a datos. |
| **Controlador**  | `app/Controladores/*.php`                   | Recibe la acción, le pide datos al Modelo y elige qué Vista renderizar. No genera HTML ni contiene reglas de negocio. |
| **Front Controller** | `public/index.php`                      | Único punto de entrada HTTP. Lee `?accion=` y delega en el Controlador correspondiente. |

## Flujo de una petición

```mermaid
sequenceDiagram
    participant U as Usuario (navegador)
    participant FC as public/index.php (Front Controller)
    participant C as Controlador (ej: ProductoController)
    participant M as Modelo (RepositorioDatos + clases)
    participant V as Vista (ej: listado.php)

    U->>FC: GET index.php?accion=productos
    FC->>C: (new ProductoController())->listado()
    C->>M: RepositorioDatos::obtenerProductos()
    M-->>C: array de objetos Producto
    C->>V: require Vistas/productos/listado.php
    V-->>U: HTML con la tabla de productos
```

## Por qué esta separación

- **Un solo punto de entrada** (`public/index.php`) facilita controlar rutas,
  errores 404, etc. sin duplicar lógica.
- **Los Controladores son "finos"**: solo coordinan, no calculan ni imprimen
  HTML. Toda regla de negocio (stock disponible, subtotal) vive en el Modelo,
  donde se puede testear de forma aislada.
- **Las Vistas son "tontas"**: reciben variables ya resueltas y solo las
  recorren para mostrarlas. Esto permite cambiar el diseño sin tocar lógica.
- **`app/Datos` aísla el origen de los datos**. Hoy son arrays en memoria;
  el día de mañana puede ser una base de datos o una API, y ni el
  Controlador ni la Vista se enteran del cambio.

## Relaciones entre las clases del dominio

```mermaid
classDiagram
    class Categoria {
        -int id
        -string nombre
        -string descripcion
        +getNombre() string
    }
    class Producto {
        -int id
        -string nombre
        -float precio
        -int stock
        -Categoria categoria
        +hayStockDisponible(int) bool
        +descontarStock(int) bool
    }
    class Usuario {
        -int id
        -string nombre
        -string email
        -string rol
        +esAdmin() bool
    }
    class Carrito {
        -Usuario usuario
        -array items
        +agregarProducto(Producto, int) bool
        +calcularSubtotal() float
    }

    Producto "N" --> "1" Categoria : pertenece a
    Carrito "1" --> "1" Usuario : pertenece a
    Carrito "1" --> "N" Producto : contiene
```
