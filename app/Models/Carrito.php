<?php

namespace App\Models;

use App\Models\Usuario;
use App\Models\Producto;

/**
 * ============================================================
 * CLASE: Carrito
 * ============================================================
 * Representa el carrito de compras de un Usuario.
 * Se relaciona con Usuario (pertenece a uno) y con Producto
 * (contiene varios, cada uno con una cantidad).
 */
class Carrito
{
    // Propiedades privadas
    private Usuario $usuario;
    private array $items; // cada item: ['producto' => Producto, 'cantidad' => int]

    public function __construct(Usuario $usuario)
    {
        $this->usuario = $usuario;
        $this->items = [];
    }

    public function getUsuario(): Usuario
    {
        return $this->usuario;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Modifica el estado: agrega un producto al carrito si hay stock.
     * Devuelve true/false según haya podido agregarlo.
     */
    public function agregarProducto(Producto $producto, int $cantidad): bool
    {
        if (!$producto->hayStockDisponible($cantidad)) {
            return false;
        }

        $this->items[] = [
            'producto' => $producto,
            'cantidad' => $cantidad,
        ];

        return true;
    }

    /**
     * Modifica el estado: vacía todos los items del carrito.
     */
    public function vaciar(): void
    {
        $this->items = [];
    }

    /**
     * Consulta el estado: calcula el subtotal recorriendo los items
     * (estructura de control: bucle foreach).
     */
    public function calcularSubtotal(): float
    {
        $subtotal = 0.0;

        foreach ($this->items as $item) {
            $subtotal += $item['producto']->getPrecio() * $item['cantidad'];
        }

        return $subtotal;
    }

    /**
     * Consulta el estado: cuenta cuántas unidades hay en total en el carrito.
     */
    public function contarUnidades(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['cantidad'];
        }
        return $total;
    }
}