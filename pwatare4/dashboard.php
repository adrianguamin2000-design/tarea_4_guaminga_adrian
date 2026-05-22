<?php

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>

<body>

<h1>
Bienvenido <?php echo $_SESSION['usuario']; ?>
</h1>

<p>
Rol:
<?php echo $_SESSION['rol']; ?>
</p>

<a href="logout.php">
Cerrar sesión
</a>

</body>
</html>