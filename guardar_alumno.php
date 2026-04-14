<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
include 'conexion.php';

// Recibimos los datos del formulario
$matricula = $_POST['matricula'];
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$carrera = $_POST['carrera'];
$correo = $_POST['correo'];
$plantel = $_POST['plantel'];
$grado = $_POST['grado'];
$turno = $_POST['turno'];
$pasaword = $matricula; // Contraseña temporal

// SQL con todo en minúsculas como tus tablas
$sql = "INSERT INTO alumnos (matricula, nombre, carrera, correo, apellidos, plantel, grado, turno, pasaword) 
        VALUES ('$matricula', '$nombre', '$carrera', '$correo', '$apellidos', '$plantel', '$grado', '$turno', '$pasaword')";

if (mysqli_query($conexion, $sql)) {
    echo json_encode(["status" => "success", "message" => "Alumno guardado correctamente"]);
} else {
    // Si da error, aquí te dirá exactamente por qué
    echo json_encode(["status" => "error", "message" => mysqli_error($conexion)]);
}
?>