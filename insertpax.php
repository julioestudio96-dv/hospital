<?php

include 'conexion.php';

$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$contacto = $_POST['contacto'];

$sql = "INSERT INTO pacientes (nombre, cedula, contacto)
VALUES ('$nombre', '$cedula', '$contacto')";

if ($conexion->query($sql) === TRUE) {
    echo "Nuevo Paciente Ingresado";
    header("refresh:1;url=index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>