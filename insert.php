<?php

include ("conexion.php");
$con = conexion();

$id = null;
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$usuario = $_POST["usuario"];
$contraseña = $_POST["contraseña"];
$email = $_POST["email"];

$sql = "INSERT INTO users VALUES = ('$id', '$nombre', '$apellido', '$usuario', '$contraseña', '$email')"; 
$query = mysqli_query($con, $sql);

if ($query){
    Header("Location: index.php");
}