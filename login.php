<?php
session_start();
require 'conexion.php';

if($_POST){
    $usuario = $_POST['usuario'];
    $password = hash('sha256', $_POST['password']);

    $sql = $conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
    $sql->execute([$usuario,$password]);

    if($sql->rowCount()>0){
        $user = $sql->fetch(PDO::FETCH_ASSOC);
        $_SESSION['usuario']=$user['usuario'];
        $_SESSION['rol']=$user['rol_id'];
        $_SESSION['id']=$user['id'];

        header("Location: dashboard.php");
    } else {
        $error="Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Login</title>
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow">
<div class="card-body">

<h3 class="text-center">Tienda Abarrotes</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">
<input type="text" name="usuario" class="form-control mb-3" placeholder="Usuario" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>
<button class="btn btn-primary w-100">Ingresar</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
