<?php

include 'conexion.php';

$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$contacto = $_POST['contacto'];
$especialidad = $_POST['especialidad'];

$sql = "INSERT INTO doctores (nombre, cedula, contacto, especialidad)
VALUES ('$nombre', '$cedula', '$contacto', '$especialidad')";

if ($conexion->query($sql) === TRUE) {
    echo "Nuevo Doctor Ingresado";
    header("refresh:1;url=index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}
$conexion->close();
?>