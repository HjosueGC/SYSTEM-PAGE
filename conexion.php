<?php
$servidor="local host";
$usuario="root";
$password="";
$db="control_pagos";

$conexion=mysql_connect($servidor, $usuario, $password, $db);

if (!$conexion){
    die("Error conexion:" . mysql_connect_error());
}
?>