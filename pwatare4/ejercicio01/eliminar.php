<?php
session_start();

include("../conexion.php");

if($_SESSION['rol']=="admin"){

    $id = $_GET['id'];

    $sql = "DELETE FROM tareas
            WHERE id=$id";

    mysqli_query($conexion,$sql);
}

header("Location: index.php");
?>