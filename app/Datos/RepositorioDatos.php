<?php

namespace App\Datos;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;

/**
 * ============================================================
 * CLASE: RepositorioDatos
 * ============================================================
 * Simula la capa de datos del Modelo mientras no hay base de
 * datos: en vez de consultar una BD, arma y devuelve objetos
 * de dominio ya instanciados, en memoria.
 *
 * El día que se sume una base de datos real, solo se reescribe
 * el CUERPO de estos métodos (por ejemplo, para que consulten
 * con PDO). Los Controladores y Vistas no se enteran del cambio,
 * porque siguen llamando a los mismos métodos estáticos.
 */
class RepositorioDatos
{
    /**
     * Devuelve las categorías disponibles.
     */
    public static function obtenerCategorias(): array
    {
        return [
            new Categoria(1, 'Tecnologia', 'Productos electronicos y de computo'),
            new Categoria(2, 'Accesorios', 'Complementos y perifericos'),
        ];
    }

    /**
     * Devuelve el catálogo de productos, ya relacionados con su categoría.
     */
    public static function obtenerProductos(): array
    {
        $categorias = self::obtenerCategorias();

        return [
            new Producto(1, 'Notebook', 850000.00, 8, $categorias[0]),
            new Producto(2, 'Mouse inalambrico', 15000.00, 70, $categorias[1]),
            new Producto(3, 'Teclado mecanico', 32000.00, 15, $categorias[1]),
        ];
    }

    /**
     * Busca un producto por id dentro del catálogo en memoria.
     * Devuelve null si no lo encuentra (estructura de control: foreach + if).
     */
    public static function buscarProductoPorId(int $id): ?Producto
    {
        foreach (self::obtenerProductos() as $producto) {
            if ($producto->getId() === $id) {
                return $producto;
            }
        }
        return null;
    }

    /**
     * Devuelve los usuarios registrados.
     */
    public static function obtenerUsuarios(): array
    {
        return [
            new Usuario(1, 'Ana Perez', 'ana.perez@mail.com'),
            new Usuario(2, 'Juan Gomez', 'juan.gomez@mail.com', 'admin'),
        ];
    }
}
