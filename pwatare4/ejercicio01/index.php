<?php
session_start();
include("../conexion.php");

$sql = "SELECT * FROM tareas";
$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tareas</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>

<h1>Lista de tareas</h1>

<form action="agregar.php" method="POST">

<input type="text" name="titulo" placeholder="Nueva tarea">

<button type="submit">Agregar</button>

</form>

<hr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<div>

<h3>
<?php echo $fila['titulo']; ?>
</h3>

<p>
Estado:
<?php echo $fila['estado']; ?>
</p>

<a href="completar.php?id=<?php echo $fila['id']; ?>">
Completar
</a>

<?php if($_SESSION['rol']=="admin"){ ?>

<a href="eliminar.php?id=<?php echo $fila['id']; ?>">
Eliminar
</a>

<?php } ?>

</div>

<hr>

<?php } ?>

</body>
</html>