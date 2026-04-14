<?php
$conexion = new mysqli("localhost", "root", "", "control_pagos");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$user = $_POST['usuario'];
$pass = $_POST['pasaword'];

$sql = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$pass'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $datos = $resultado->fetch_assoc();
    if ($datos['tipo'] == 'admin') {
        header("Location: admin_index.php");
    } else {
        header("Location: pago_alumno.php");
    }
    exit();
} else {
    header("Location: index.html?error=1");
    exit();
}
?>