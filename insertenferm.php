<?php

include 'conexion.php';


$nombre = $_POST['nombre'];


$sql = "INSERT INTO enfermedades (nombre)
VALUES ('$nombre')";

if ($conexion->query($sql) === TRUE) {
    echo "Nueva Enfermedad Ingresada";
    header("refresh:1;url=index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>
