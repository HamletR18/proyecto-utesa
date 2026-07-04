<?php

$conexion = mysqli_connect("localhost", "root", "hamletreyes", "paginaweb_utesa");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>