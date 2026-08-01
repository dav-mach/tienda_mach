<?php

namespace App\Controllers;

use App\Datos\RepositorioDatos;
use App\Models\Carrito;

/**
 * ============================================================
 * CONTROLADOR: CarritoController
 * ============================================================
 * Arma un carrito de ejemplo para demostrar la relación entre
 * Usuario, Producto y Carrito, y el cálculo del subtotal.
 */
class CarritoController
{
    /**
     * Acción: resumen del carrito (?accion=carrito)
     */
    public function resumen(): void
    {
        $usuarios = RepositorioDatos::obtenerUsuarios();
        $productos = RepositorioDatos::obtenerProductos();

        // El Modelo resuelve la lógica: crear carrito y agregar productos
        $carrito = new Carrito($usuarios[0]);
        $carrito->agregarProducto($productos[0], 1); // 1 notebook
        $carrito->agregarProducto($productos[1], 2); // 2 mouses inalámbricos

        $subtotal = $carrito->calcularSubtotal();

        require __DIR__ . '/../Views/carrito/resumen.php';
    }
}
