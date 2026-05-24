<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

# AGREGAR PRODUCTOS AL CARRITO
if(isset($_POST['agregar'])){

    $producto_id = $_POST['producto'];
    $cantidad = $_POST['cantidad'];

    $stmt = $conexion->prepare("
    SELECT * FROM productos
    WHERE id=?
    ");

    $stmt->execute([$producto_id]);

    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if($producto){

        if($cantidad <= 0){

            $mensaje = "Cantidad inválida";

        } else {

            $_SESSION['carrito'][] = [

                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $producto['precio'] * $cantidad
            ];

            $mensaje = "Producto agregado al carrito";
        }
    }
}

# ELIMINAR PRODUCTOS DEL CARRITO
if(isset($_GET['eliminar'])){

    $index = $_GET['eliminar'];

    unset($_SESSION['carrito'][$index]);

    $_SESSION['carrito'] = array_values($_SESSION['carrito']);

    $mensaje = "Producto eliminado";
}

# PROCESAR VENTA
if(isset($_POST['procesar']) && !empty($_SESSION['carrito'])){

    try{

        $conexion->beginTransaction();

        $total = 0;

        foreach($_SESSION['carrito'] as $item){

            $total += $item['subtotal'];
        }

        # REGISTRAR VENTA
        $stmt = $conexion->prepare("
        INSERT INTO ventas(usuario_id,total)
        VALUES(?,?)
        ");

        $stmt->execute([
            $_SESSION['id'],
            $total
        ]);

        $venta_id = $conexion->lastInsertId();

        foreach($_SESSION['carrito'] as $item){

            # VERIFICAR STOCK
            $stmt = $conexion->prepare("
            SELECT stock
            FROM productos
            WHERE id=?
            ");

            $stmt->execute([$item['id']]);

            $stock = $stmt->fetchColumn();

            if($stock < $item['cantidad']){

                throw new Exception(
                    "Stock insuficiente para ".$item['nombre']
                );
            }

            # GUARDAR DETALLE
            $stmt = $conexion->prepare("
            INSERT INTO detalle_ventas
            (venta_id,producto_id,cantidad,precio_unitario)
            VALUES(?,?,?,?)
            ");

            $stmt->execute([

                $venta_id,
                $item['id'],
                $item['cantidad'],
                $item['precio']
            ]);

            # DESCONTAR STOCK
            $stmt = $conexion->prepare("
            UPDATE productos
            SET stock = stock - ?
            WHERE id=?
            ");

            $stmt->execute([

                $item['cantidad'],
                $item['id']
            ]);
        }

        $conexion->commit();

        $ticket = $_SESSION['carrito'];

        $_SESSION['carrito'] = [];

        $mensaje = "Venta realizada correctamente";

    }catch(Exception $e){

        $conexion->rollBack();

        $mensaje = $e->getMessage();
    }
}

# OBTENER PRODUCTOS
$productos = $conexion->query("
SELECT * FROM productos
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Punto de Venta</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container-fluid mt-4">

<div class="row">

<!-- PRODUCTOS -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h2 class="text-center">
PUNTO DE VENTA
</h2>

<hr>

<?php if(isset($mensaje)): ?>

<div class="alert alert-info">

<?= $mensaje ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Producto
</label>

<select name="producto" class="form-control">

<?php while($p = $productos->fetch(PDO::FETCH_ASSOC)){ ?>

<option value="<?= $p['id'] ?>">

<?= $p['nombre'] ?>

| Stock: <?= $p['stock'] ?>

| $<?= $p['precio'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Cantidad
</label>

<input type="number"
name="cantidad"
class="form-control"
min="1"
required>

</div>

<button type="submit"
name="agregar"
class="btn btn-success w-100">

Agregar al carrito

</button>

</form>

<hr>

<a href="dashboard.php"
class="btn btn-secondary w-100">

Volver al Dashboard

</a>

</div>

</div>

</div>

<!-- CARRITO -->

<div class="col-md-8">

<div class="card shadow">

<div class="card-body">

<h3>
Carrito de Compra
</h3>

<?php if(empty($_SESSION['carrito'])): ?>

<div class="alert alert-warning">

El carrito está vacío

</div>

<?php endif; ?>

<table class="table table-bordered table-striped">

<tr>

<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
<th>Eliminar</th>

</tr>

<?php

$total = 0;

foreach($_SESSION['carrito'] as $index => $item):

$total += $item['subtotal'];

?>

<tr>

<td><?= $item['nombre'] ?></td>

<td><?= $item['cantidad'] ?></td>

<td>$<?= $item['precio'] ?></td>

<td>$<?= $item['subtotal'] ?></td>

<td>

<a href="?eliminar=<?= $index ?>"
class="btn btn-danger btn-sm">

X

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<h2 class="text-end">

TOTAL: $<?= $total ?>

</h2>

<form method="POST">

<button type="submit"
name="procesar"
class="btn btn-primary w-100"
<?= empty($_SESSION['carrito']) ? 'disabled' : '' ?>>

Procesar Venta

</button>

</form>

</div>

</div>

<!-- TICKET -->

<?php if(isset($ticket)): ?>

<div class="card shadow mt-4">

<div class="card-body">

<h3 class="text-center">

=========== TICKET ===========

</h3>

<hr>

<p>

<strong>Cajero:</strong>

<?= $_SESSION['usuario'] ?>

</p>

<p>

<strong>Fecha:</strong>

<?= date('Y-m-d H:i:s') ?>

</p>

<hr>

<?php

$total_ticket = 0;

foreach($ticket as $t):

$total_ticket += $t['subtotal'];

?>

<p>

<?= $t['nombre'] ?>

x<?= $t['cantidad'] ?>

= $<?= $t['subtotal'] ?>

</p>

<?php endforeach; ?>

<hr>

<h4>

TOTAL PAGADO:
$<?= $total_ticket ?>

</h4>

<hr>

<p class="text-center">

Gracias por su compra

</p>

</div>

</div>

<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
