<?php
/**
 * ============================================================
 * VISTA: resumen.php
 * ============================================================
 * @var \App\Models\Carrito $carrito
 * @var float $subtotal
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - Tienda de Mach</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background:#f6f7f9; }
        h1 { color:#2b2d42; }
        ul { background:#fff; padding: 20px 40px; border-radius: 8px; }
        .total { font-size: 1.2em; margin-top: 20px; }
        a { color:#3a86ff; text-decoration:none; }
    </style>
</head>
<body>
    <h1>Carrito de <?= htmlspecialchars($carrito->getUsuario()->getNombre()) ?></h1>

    <ul>
        <?php foreach ($carrito->getItems() as $item): ?>
            <li>
                <?= htmlspecialchars($item['producto']->getNombre()) ?>
                &times; <?= $item['cantidad'] ?>
                = $<?= number_format($item['producto']->getPrecio() * $item['cantidad'], 2) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="total"><strong>Subtotal: $<?= number_format($subtotal, 2) ?></strong></p>
    <p><a href="index.php?accion=productos">&larr; Volver al catálogo</a></p>
</body>
</html>
