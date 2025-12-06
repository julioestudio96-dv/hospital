<?php

$conexion = new mysqli('localhost', 'root', '', 'hospital');

if($conexion ->connect_error){
    die('conexion fallida:' . $conexion->connect_error);
}
?>