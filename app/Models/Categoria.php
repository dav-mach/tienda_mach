<?php

namespace App\Models;

/**
 * ============================================================
 * CLASE: Categoria
 * ============================================================
 * Representa una categoría del catálogo (ej: "Tecnología").
 * Un Producto tiene una Categoria asociada (relación 1 a 1
 * desde el lado del producto; una Categoria puede tener
 * muchos Productos).
 */
class Categoria
{
    // Propiedades privadas
    private int $id;
    private string $nombre;
    private string $descripcion;

    public function __construct(int $id, string $nombre, string $descripcion = '')
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }
}