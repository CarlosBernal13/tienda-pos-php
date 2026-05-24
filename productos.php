<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['rol'] != 1){
    header("Location: dashboard.php");
    exit();
}
if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];

    $sql = $conexion->prepare("INSERT INTO productos(nombre, precio, stock, categoria_id) VALUES(?,?,?,?)");
    $sql->execute([$nombre,$precio,$stock,$categoria]);
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $sql = $conexion->prepare("DELETE FROM productos WHERE id=?");
    $sql->execute([$id]);
}

$productos = $conexion->query("
SELECT productos.*, categorias.nombre as categoria
FROM productos
INNER JOIN categorias ON productos.categoria_id = categorias.id
");
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Inventario</title>
</head>
<body>

<div class="container mt-4">

<h2>Inventario</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Volver</a>

<form method="POST" class="row mb-4">

<div class="col-md-3">
<input type="text" name="nombre" class="form-control" placeholder="Producto" required>
</div>

<div class="col-md-2">
<input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required>
</div>

<div class="col-md-2">
<input type="number" name="stock" class="form-control" placeholder="Stock" required>
</div>

<div class="col-md-3">
<select name="categoria" class="form-control">
<option value="1">Bebidas</option>
<option value="2">Botanas</option>
<option value="3">Lácteos</option>
</select>
</div>

<div class="col-md-2">
<button name="agregar" class="btn btn-success w-100">Agregar</button>
</div>

</form>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Precio</th>
<th>Stock</th>
<th>Categoría</th>
<th>Acciones</th>
</tr>

<?php while($p = $productos->fetch(PDO::FETCH_ASSOC)){ ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['nombre'] ?></td>
<td>$<?= $p['precio'] ?></td>
<td><?= $p['stock'] ?></td>
<td><?= $p['categoria'] ?></td>
<td>
<a href="?eliminar=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
