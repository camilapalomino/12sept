<?php
include("conexion.php");
$con = conexion();
$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE ID = '$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>