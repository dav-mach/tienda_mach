# Tienda Mach — Fundamentos de PHP, POO y MVC manual

Proyecto base de la "Tienda Mach". **No implementa e-commerce
completo**: sienta las bases — sintaxis de PHP, POO y una arquitectura MVC
manual (sin framework) — 

## 1. Requisitos previos

- **XAMPP** (o MAMP): incluye PHP y Apache. https://www.apachefriends.org
- **PHP 8.1 o superior** (viene incluido en XAMPP; verificar con `php -v`).
- **Composer**: https://getcomposer.org/download/
- **Git**: https://git-scm.com/downloads

## 2. Instalación paso a paso

1. **Instalar XAMPP** y levantar el módulo Apache desde el panel de control.
2. **Ubicar el proyecto dentro de `htdocs`** (carpeta de XAMPP donde vive el
   código que Apache sirve):
   - Windows: `C:\xampp\htdocs\tienda-php`
   - macOS: `/Applications/XAMPP/htdocs/tienda-php`
3. **Clonar o copiar este repositorio** dentro de esa carpeta.
4. **Instalar dependencias / generar el autoload de Composer**, parado en la
   raíz del proyecto:
   ```bash
   composer install
   ```
   (Si no hay dependencias externas todavía, `composer dump-autoload` alcanza
   para regenerar el mapeo PSR-4 de `App\` -> `app/`).
5. **Abrir en el navegador**:
   ```
   http://localhost/tienda_mach/public/index.php?accion=productos
   ```


## 3. Estructura de carpetas

```
tienda_mach/
├── composer.json              # Autoload PSR-4: App\ -> app/
├── .gitignore
├── README.md
│   
├── app/
│   ├── Models/                # POO: Producto, Categoria, Usuario, Carrito
│   │   ├── Producto.php
│   │   ├── Categoria.php
│   │   ├── Usuario.php
│   │   └── Carrito.php
│   ├── Datos/
│   │   └── RepositorioDatos.php  # Datos en memoria (sin base de datos todavía)
│   ├── Controllers/
│   │   ├── ProductoController.php
│   │   └── CarritoController.php
│   └── Views/
│       ├── productos/listado.php
│       └── carrito/resumen.php
└── public/
    └── index.php                # Front controller (único punto de entrada HTTP)
```

Ver el detalle de qué carpeta cumple qué rol de MVC en
[`docs/arquitectura-mvc.md`](docs/arquitectura-mvc.md).

## 4. Flujo funcional implementado

- `?accion=productos` → `ProductoController::listado()` → pide productos al
  Modelo → los muestra en `Views/productos/listado.php`.
- `?accion=carrito` → `CarritoController::resumen()` → arma un `Carrito` de
  ejemplo, calcula el subtotal → lo muestra en `Views/carrito/resumen.php`.

## 5. Buenas prácticas de Git usadas en este proyecto

- Un commit por sesión de trabajo, con mensajes descriptivos. Convención
  sugerida (estilo *Conventional Commits*):
  - `feat: agrega clase Carrito con cálculo de subtotal`
  - `docs: agrega diagrama de arquitectura MVC`
- Evitar commits genéricos como `"cambios"` o `"update"`.
- `vendor/` y `composer.lock` quedan fuera del control de versiones (ver
  `.gitignore`) porque se regeneran con `composer install`.


## Autor

**David Mach**