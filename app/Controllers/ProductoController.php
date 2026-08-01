<?php

namespace App\Controllers;

use App\Datos\RepositorioDatos;

/**
 * ============================================================
 * CONTROLADOR: ProductoController
 * ============================================================
 * Recibe la acción desde el front controller (public/index.php),
 * le pide los datos al Modelo (RepositorioDatos) y se los pasa
 * a la Vista correspondiente para que arme el HTML.
 * El Controlador NUNCA genera HTML ni contiene reglas de negocio:
 * solo coordina Modelo <-> Vista.
 */
class ProductoController
{
    /**
     * Acción: listado de productos (?accion=productos)
     */
    public function listado(): void
    {
        $productos = RepositorioDatos::obtenerProductos(); // 1. pide los datos al Modelo

        require __DIR__ . '/../Views/productos/listado.php'; // 2. delega en la Vista
    }
}
