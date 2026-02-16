<?php
session_start();

require_once __DIR__ . '/includes/auth_cliente.php';
require_once __DIR__ . '/includes/descuentos.php';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';

$carrito = $_SESSION['carrito'] ?? [];
$total   = 0;
?>

<div class="container my-5">

    <h2 class="text-center mb-4">🛒 Carrito de compras</h2>

    <?php if (empty($carrito)): ?>

        <div class="alert alert-info text-center">
            Tu carrito está vacío.
        </div>

        <div class="text-center">
            <a href="home.php" class="btn btn-secondary">
                Volver al catálogo
            </a>
        </div>

    <?php else: ?>

        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Descuento</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($carrito as $id => $item): ?>

                <?php
                $cantidad   = $item['cantidad'];
                $precioBase = $item['precio'];

                $descuento  = obtenerDescuentoPorCantidad($cantidad);
                $precioFinal = $precioBase * (1 - $descuento);
                $subtotal   = $precioFinal * $cantidad;

                $total += $subtotal;
                ?>

                <tr>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>

                    <td>
                        $<?= number_format($precioBase, 0, ',', '.') ?>
                    </td>

                    <td>
                        <?= $descuento > 0 ? ($descuento * 100) . '%' : '—' ?>
                    </td>

                    <td>
                        <a href="actualizar_carrito.php?id=<?= $id ?>&accion=menos"
                           class="btn btn-outline-secondary btn-sm">−</a>

                        <span class="mx-2"><?= $cantidad ?></span>

                        <a href="actualizar_carrito.php?id=<?= $id ?>&accion=mas"
                           class="btn btn-outline-secondary btn-sm">+</a>
                    </td>

                    <td>
                        $<?= number_format($subtotal, 0, ',', '.') ?>
                    </td>

                    <td>
                        <a href="quitar_carrito.php?id=<?= $id ?>"
                           class="btn btn-outline-danger btn-sm">
                            Quitar
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th colspan="2">
                        $<?= number_format($total, 0, ',', '.') ?>
                    </th>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between mt-4">
            <a href="vaciar_carrito.php" class="btn btn-outline-secondary">
                Vaciar carrito
            </a>

            <a href="confirmar_pedido.php" class="btn btn-success">
                Finalizar compra
            </a>
        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
