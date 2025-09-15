<?php

include("conexion.php");
$con = conexion();
$sql = "SELECT * FROM users";
$query = mysqli_query($con, $sql);
?>

