<?php
session_start();

/* =========================
   SEGURIDAD ADMIN
========================= */
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/auth_admin.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/conexion.php';

/* =========================
   VALIDACIÓN ID
========================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Pago no válido.");
}

$idPago = (int) $_GET['id'];

/* =========================
   OBTENER DATOS DEL PAGO
========================= */
$stmt = $conexion->prepare("
    SELECT 
        pa.*,
        pe.ID_Pedido,
        pe.Total,
        cl.Primer_Nombre,
        cl.Apellido_Paterno,
        cl.email
    FROM elpago pa
    INNER JOIN elpedido pe ON pe.ID_Pedido = pa.ID_Pedido
    INNER JOIN elusuar_cliente cl ON cl.ID_Cliente = pe.ID_Cliente
    WHERE pa.ID_Pago = ?
");
$stmt->bind_param("i", $idPago);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Pago no encontrado.");
}

$pago = $res->fetch_assoc();
?>

<?php
/* =========================
   HEADER ADMIN (ÚNICO)
========================= */
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/header_admin.php';
?>

<h2 class="mb-4">Detalle del Pago #<?= $pago['ID_Pago'] ?></h2>

<ul class="list-group mb-4">
    <li class="list-group-item">
        <strong>Cliente:</strong>
        <?= $pago['Primer_Nombre'] . ' ' . $pago['Apellido_Paterno'] ?>
    </li>
    <li class="list-group-item">
        <strong>Email:</strong> <?= $pago['email'] ?>
    </li>
    <li class="list-group-item">
        <strong>Pedido:</strong> #<?= $pago['ID_Pedido'] ?>
    </li>
    <li class="list-group-item">
        <strong>Total:</strong>
        $<?= number_format($pago['Total'], 0, ',', '.') ?>
    </li>
    <li class="list-group-item">
        <strong>Método de pago:</strong> <?= htmlspecialchars($pago['Metodo_Pago']) ?>
    </li>
    <li class="list-group-item">
        <strong>Referencia:</strong> <?= htmlspecialchars($pago['Referencia']) ?>
    </li>
    <li class="list-group-item">
        <strong>Estado actual:</strong>
        <span class="badge bg-<?=
            $pago['Estado'] === 'aprobado' ? 'success' :
            ($pago['Estado'] === 'pendiente' ? 'warning' : 'danger')
        ?>">
            <?= ucfirst($pago['Estado']) ?>
        </span>
    </li>
</ul>

<form action="pago_actualizar.php" method="POST" class="card p-3 mb-4">
    <input type="hidden" name="id_pago" value="<?= $pago['ID_Pago'] ?>">

    <label class="form-label">Cambiar estado del pago</label>
    <select name="estado" class="form-select mb-3" required>
        <option value="aprobado" <?= $pago['Estado'] === 'aprobado' ? 'selected' : '' ?>>
            Aprobado
        </option>
        <option value="pendiente" <?= $pago['Estado'] === 'pendiente' ? 'selected' : '' ?>>
            Pendiente
        </option>
        <option value="rechazado" <?= $pago['Estado'] === 'rechazado' ? 'selected' : '' ?>>
            Rechazado
        </option>
    </select>

    <div class="d-flex gap-2">
        <button class="btn btn-success">Guardar cambios</button>
        <a href="pagos.php" class="btn btn-secondary">Volver</a>
    </div>
</form>

<?php
/* =========================
   FOOTER ADMIN
========================= */
require_once $_SERVER['DOCUMENT_ROOT'] . '/ELEKTRA/includes/footer_admin.php';
?>
