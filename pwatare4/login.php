<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include("conexion.php");

if($_POST){

    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios
            WHERE usuario='$usuario'
            AND clave='$clave'";

    $resultado = mysqli_query($conexion,$sql);

    if(mysqli_num_rows($resultado)>0){

        $datos = mysqli_fetch_assoc($resultado);

        $_SESSION['usuario'] = $datos['usuario'];
        $_SESSION['rol'] = $datos['rol'];
        $_SESSION['id'] = $datos['id'];

        header("Location: dashboard.php");

    }else{
        echo "Datos incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>

<body>

<h2>Iniciar Sesión</h2>

<form method="POST">

<input type="text" name="usuario" placeholder="Usuario">

<br><br>

<input type="password" name="clave" placeholder="Clave">

<br><br>

<button type="submit">Entrar</button>

</form>

</body>
</html>