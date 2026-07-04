<?php
require_once("conexion.php");

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$sexo = $_POST["sexo"];
$correo = $_POST["correo"];
$direccion = $_POST["direccion"];

$insertar = mysqli_query(
    $conexion,
    "INSERT INTO cliente(nomcli, apecli, sexo, corcli, dircli)
    VALUES('$nombre','$apellido','$sexo','$correo','$direccion')"
);

if($insertar){
    echo "DATOS GUARDADOS";
}else{
    echo "ERROR: " . mysqli_error($conexion);
}
?>