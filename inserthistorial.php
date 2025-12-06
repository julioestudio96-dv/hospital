<?php

include 'conexion.php';


$id_paciente = $_POST['id_paciente'];
$id_doctor = $_POST['id_doctor'];
$id_enfermedad = $_POST['id_enfermedad'];
$consulta = $_POST['consulta'];

$sql = "INSERT INTO historial (id_paciente, id_doctor, id_enfermedad, consulta)
VALUES ('$id_paciente', '$id_doctor ', '$id_enfermedad', '$consulta')";

if ($conexion->query($sql) === TRUE) {
    echo "Consulta Ingresada";
    header("refresh:1;url=index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>
