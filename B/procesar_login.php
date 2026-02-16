<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.php?error=Complete todos los campos");
    exit;
}

/* 🔍 Buscar cliente (TABLA CORRECTA) */
$sql = "
    SELECT ID_Cliente, email, password, Estado
    FROM elusuar_cliente
    WHERE email = ?
    LIMIT 1
";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    die("Error SQL: " . $conexion->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows !== 1) {
    header("Location: login.php?error=Usuario no encontrado");
    exit;
}

$cliente = $result->fetch_assoc();

if ($cliente['Estado'] !== 'activo') {
    header("Location: login.php?error=Usuario inactivo");
    exit;
}

if (!password_verify($password, $cliente['password'])) {
    header("Location: login.php?error=Contraseña incorrecta");
    exit;
}

/* 🔐 Crear sesión cliente */
$_SESSION['cliente_id']    = $cliente['ID_Cliente'];
$_SESSION['cliente_email'] = $cliente['email'];

/* 🚀 Redirección */
header("Location: home.php");
exit;
