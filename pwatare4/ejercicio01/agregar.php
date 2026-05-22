<?php
session_start();
include("../conexion.php");

$titulo = $_POST['titulo'];

$idusuario = $_SESSION['id'];

$sql = "INSERT INTO tareas
(titulo,estado,usuario_id)

VALUES

('$titulo','Pendiente','$idusuario')";

mysqli_query($conexion,$sql);

header("Location: index.php");
?>