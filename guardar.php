<?php

$conexion = new mysqli("localhost","root","","cuestionario");

if($conexion->connect_error){
die("Error de conexion");
}

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$p1 = $_POST['pregunta1'];
$p2 = $_POST['pregunta2'];

$sql = "INSERT INTO respuestas(nombre,correo,pregunta1,pregunta2)
VALUES('$nombre','$correo','$p1','$p2')";

$conexion->query($sql);

echo "Respuestas guardadas correctamente";

?>