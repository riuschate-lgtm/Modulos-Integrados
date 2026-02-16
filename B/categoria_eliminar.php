<?php
require_once __DIR__ . '/../includes/auth_admin.php';
require_once __DIR__ . '/../includes/conexion.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: categorias.php");
    exit;
}

$sql = "DELETE FROM elcategoria WHERE id_categoria = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: categorias.php");
exit;

