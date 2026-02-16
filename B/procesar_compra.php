<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

/* 🔐 Validar cliente */
if (empty($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

/* 🛒 Validar carrito */
if (empty($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}

$idCliente = $_SESSION['cliente_id'];
$carrito   = $_SESSION['carrito'];

$subtotal = 0;

foreach ($carrito as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
}

$impuestos = 0; // académico
$total     = $subtotal + $impuestos;

/* =========================
   CREAR PEDIDO
========================= */
$sqlPedido = "
    INSERT INTO elpedido
    (ID_Cliente, Fecha_Pedido, Estado, Total, Subtotal, Impuestos, Estado_Pago)
    VALUES (?, CURDATE(), 'pendiente', ?, ?, ?, 'pendiente')
";

$stmtPedido = $conexion->prepare($sqlPedido);
$stmtPedido->bind_param("iddd", $idCliente, $total, $subtotal, $impuestos);
$stmtPedido->execute();

$idPedido = $stmtPedido->insert_id;

/* =========================
   DETALLE DEL PEDIDO
========================= */
$sqlDetalle = "
    INSERT INTO eldetalle_pedi
    (ID_Pedido, ID_Producto, Cantidad, Precio, Subtotal, Estado)
    VALUES (?, ?, ?, ?, ?, 'activo')
";

$stmtDetalle = $conexion->prepare($sqlDetalle);

foreach ($carrito as $item) {

    $idProducto = $item['id'];
    $cantidad   = $item['cantidad'];
    $precio     = $item['precio'];
    $sub        = $precio * $cantidad;

    $stmtDetalle->bind_param(
        "iiidd",
        $idPedido,
        $idProducto,
        $cantidad,
        $precio,
        $sub
    );

    $stmtDetalle->execute();
}

/* =========================
   LIMPIAR CARRITO
========================= */
unset($_SESSION['carrito']);

/* =========================
   REDIRECCIÓN FINAL
========================= */
header("Location: compra_exitosa.php?pedido=" . $idPedido);
exit;
