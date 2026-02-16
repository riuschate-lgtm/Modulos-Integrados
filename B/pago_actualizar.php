<?php
session_start();

/* =========================
   SEGURIDAD ADMIN
========================= */
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/auth_admin.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/conexion.php';

/* =========================
   VALIDAR POST
========================= */
if (
    empty($_POST['id_pago']) ||
    empty($_POST['estado'])
) {
    header("Location: pagos.php");
    exit;
}

$idPago = (int) $_POST['id_pago'];
$estado = $_POST['estado'];

/* =========================
   VALIDAR ESTADO PERMITIDO
========================= */
$estadosPermitidos = ['aprobado', 'pendiente', 'rechazado'];

if (!in_array($estado, $estadosPermitidos, true)) {
    die("Estado de pago no válido.");
}

/* =========================
   ACTUALIZAR ESTADO
========================= */
$stmt = $conexion->prepare("
    UPDATE elpago 
    SET Estado = ? 
    WHERE ID_Pago = ?
");
$stmt->bind_param("si", $estado, $idPago);
$stmt->execute();

/* =========================
   REDIRECCIÓN
========================= */
header("Location: pago_ver.php?id=" . $idPago);
exit;

