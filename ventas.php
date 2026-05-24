<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$ventas = $conexion->query("
SELECT 
ventas.id,
usuarios.usuario,
ventas.total,
ventas.fecha
FROM ventas
INNER JOIN usuarios ON ventas.usuario_id = usuarios.id
ORDER BY ventas.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Historial de Ventas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Historial de Ventas</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Volver
</a>

<table class="table table-bordered table-striped">

<tr>
<th>ID Venta</th>
<th>Usuario</th>
<th>Total</th>
<th>Fecha</th>
</tr>

<?php while($v = $ventas->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= $v['id'] ?></td>

<td><?= $v['usuario'] ?></td>

<td>$<?= $v['total'] ?></td>

<td><?= $v['fecha'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
