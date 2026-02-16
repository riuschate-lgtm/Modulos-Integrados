<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 🔐 destruir SOLO sesión admin */
unset($_SESSION['admin_id']);
unset($_SESSION['admin_usuario']); // o admin_email si usas email

/* 🔒 regenerar sesión por seguridad */
session_regenerate_id(true);

/* 🔁 volver a login */
header("Location: login.php");
exit;

