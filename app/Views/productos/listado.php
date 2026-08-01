<?php
/**
 * ============================================================
 * VISTA: listado.php
 * ============================================================
 * Solo se encarga de mostrar HTML a partir de los datos que
 * le pasó el Controlador ($productos). No calcula nada,
 * no accede a datos: solo pinta.
 *
 * @var \App\Models\Producto[] $productos
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de productos - Tienda Mach</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background:#f6f7f9; }
        h1 { color:#2b2d42; }
        table { border-collapse: collapse; width: 100%; background:#fff; }
        th, td { border: 1px solid #ddd; padding: 10px 14px; text-align: left; }
        th { background:#2b2d42; color:#fff; }
        tr:nth-child(even) { background:#f2f2f2; }
        a { color:#3a86ff; text-decoration:none; }
    </style>
</head>
<body>
    <h1>Catálogo de productos</h1>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                    <td><?= htmlspecialchars($producto->getCategoria()?->getNombre() ?? 'Sin categoría') ?></td>
                    <td>$<?= number_format($producto->getPrecio(), 2) ?></td>
                    <td><?= $producto->getStock() ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php?accion=carrito">Ver carrito de ejemplo &rarr;</a></p>
</body>
</html>
