<?php

include 'conexion.php';

$sql = "SELECT a.consulta, 
b.nombre AS paciente, 
c.nombre AS doctor, 
d.nombre AS enfermedad FROM historial a 
JOIN pacientes b ON a.id_paciente = b.id  
JOIN doctores c ON a.id_doctor = c.id 
JOIN enfermedades d ON a.id_enfermedad = d.id";

$result = $conexion->query($sql);
if ($result->num_rows > 0) {
    while ($fila = $result -> fetch_assoc()){
        echo 
        "<p>Consulta: " . $fila['consulta'] . 
        "<p>Paciente: " . $fila['paciente'] . 
        "<p>Doctor: " . $fila['doctor'] . 
        "<p>Enfermedad: " . $fila['enfermedad'] . "</p><hr>";

    }
}
else {
    echo "NO hay nada en la base de datos";
}
?>                  