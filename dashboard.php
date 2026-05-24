<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">
<div class="card-body">

<h2>Bienvenido <?= $_SESSION['usuario'] ?></h2>

<?php if($_SESSION['rol'] == 1){ ?>

<!-- ADMIN -->

<div class="mt-4">
<h4>Administrador</h4>

<a href="productos.php" class="btn btn-success">
Inventario
</a>

<a href="vender.php" class="btn btn-warning">
Punto de Venta
</a>

<a href="ventas.php" class="btn btn-primary">
Historial Ventas
</a>

</div>

<?php } else { ?>

<!-- CAJERO -->

<div class="mt-4">
<h4>Cajero</h4>

<a href="vender.php" class="btn btn-warning btn-lg">
Abrir Punto de Venta
</a>

<a href="ventas.php" class="btn btn-primary">
Historial Ventas
</a>

</div>

<?php } ?>

<div class="mt-4">
<a href="logout.php" class="btn btn-danger">
Cerrar sesión
</a>
</div>

</div>
</div>

</div>

</body>
</html>
