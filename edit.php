<?php

include ("conexion.php");
$con = conexion();

$id =$_POST["ID"];
$nombre = $_POST["nombre"];
$apeliido = $_POST["apellido"];
$usuario = $_POST["usuario"];
$contraseña = $_POST["contraseña"];
$email = $_POST["email"];

$sql = "UPDATE users SET NAME ='$name', apellido ='$apellido', usuario ='$usuario', contraseña ='$contraseña', email = '$email' WHERE ID ='$id'"; $query = mysqli_query($con, $sql);
$query = mysqli_query($con, $sql);

if ($query){
    Header("Location: index.php");
}