<?php

namespace App\Models;

use App\Models\Categoria;

/**
 * ============================================================
 * CLASE: Producto
 * ============================================================
 * Representa un producto del catálogo.
 * Se relaciona con Categoria (composición: cada producto conoce
 * a su categoría) y es el objeto que después va a viajar dentro
 * del Carrito.
 */
class Producto
{
    // Propiedades privadas
    private int $id;
    private string $nombre;
    private float $precio;
    private int $stock;
    private ?Categoria $categoria;

    public function __construct(
        int $id,
        string $nombre,
        float $precio,
        int $stock,
        ?Categoria $categoria = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->categoria = $categoria;
    }

    // --- Getters (métodos que consultan el estado) ---

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getCategoria(): ?Categoria
    {
        return $this->categoria;
    }

    // --- Lógica de negocio simple ---

    /**
     * Consulta si hay stock suficiente para una cantidad pedida.
     * (estructura de control: condicional dentro de una expresión)
     */
    public function hayStockDisponible(int $cantidadSolicitada): bool
    {
        return $cantidadSolicitada > 0 && $cantidadSolicitada <= $this->stock;
    }

    /**
     * Modifica el estado: descuenta stock si hay disponibilidad.
     * Devuelve true si pudo descontar, false si no había stock.
     */
    public function descontarStock(int $cantidad): bool
    {
        if (!$this->hayStockDisponible($cantidad)) {
            return false;
        }
        $this->stock -= $cantidad;
        return true;
    }
}
