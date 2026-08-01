<?php

namespace App\Models;

/**
 * ============================================================
 * CLASE: Usuario
 * ============================================================
 * Representa a un usuario de la tienda (cliente o administrador).
 * Un Usuario puede tener un Carrito asociado.
 */
class Usuario
{
    // Propiedades privadas
    private int $id;
    private string $nombre;
    private string $email;
    private string $rol; // 'cliente' | 'admin'

    public function __construct(int $id, string $nombre, string $email, string $rol = 'cliente')
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->rol = $rol;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Consulta el estado: informa si el usuario tiene rol de administrador.
     */
    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    /**
     * Modifica el estado: permite cambiar el rol del usuario.
     */
    public function cambiarRol(string $nuevoRol): void
    {
        $this->rol = $nuevoRol;
    }
}