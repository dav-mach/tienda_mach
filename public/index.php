<?php

/**
 * ============================================================
 * FRONT CONTROLLER
 * ============================================================
 * Único punto de entrada de toda la aplicación (patrón MVC
 * manual, sin framework). Toda petición pasa por acá.
 *
 * Responsabilidad: leer qué "acción" se pidió (?accion=...)
 * y delegar en el Controlador correspondiente. No sabe nada
 * de datos ni de HTML: solo enruta.
 */

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\CarritoController;
use App\Controllers\ProductoController;

// Acción solicitada por query string. Por defecto: listado de productos.
$accion = $_GET['accion'] ?? 'productos';

switch ($accion) {
    case 'productos':
        (new ProductoController())->listado();
        break;

    case 'carrito':
        (new CarritoController())->resumen();
        break;

    default:
        http_response_code(404);
        echo '<h1>404 - Acción no encontrada</h1>';
        echo '<p><a href="index.php?accion=productos">Volver al catálogo</a></p>';
        break;
}
