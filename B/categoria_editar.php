<?php
session_start();

require_once __DIR__ . '/../includes/auth_admin.php';
require_once __DIR__ . '/../includes/conexion.php';

function generarSlug($texto) {
    $texto = strtolower($texto);
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT', $texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $conexion->prepare(
    "SELECT * FROM elcategoria
     WHERE ID_Categoria = ? AND Estado = 1"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: categorias.php");
    exit;
}

$c = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $orden = (int)($_POST['orden'] ?? 0);
    $destacada = isset($_POST['destacada']) ? 1 : 0;
    $slug = generarSlug($nombre);

    $upd = $conexion->prepare(
        "UPDATE elcategoria
         SET Nombre_Categoria = ?,
             Descripcion = ?,
             Slug = ?,
             Orden = ?,
             Destacada = ?
         WHERE ID_Categoria = ?"
    );

    $upd->bind_param(
        "sssiii",
        $nombre,
        $descripcion,
        $slug,
        $orden,
        $destacada,
        $id
    );

    $upd->execute();
    header("Location: categorias.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Editar Categoría</h2>

    <form method="post">

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="<?= htmlspecialchars($c['Nombre_Categoria']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"><?= htmlspecialchars($c['Descripcion']) ?></textarea>
        </div>

        <div class="mb-3">
            <label>Orden</label>
            <input type="number" name="orden" class="form-control" value="<?= (int)$c['Orden'] ?>">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="destacada" id="destacada"
                <?= $c['Destacada'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="destacada">
                Categoría destacada
            </label>
        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="categorias.php" class="btn btn-secondary">Cancelar</a>

    </form>
</div>

</body>
</html>
