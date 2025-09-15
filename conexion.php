<?php

function conexion(){
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "users_crud";

    $connect = mysqli_connect($host, $user, $password, $db);

    mysqli_select_db($connect, $db);

    return $connect;
}

