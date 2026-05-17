<?php
// Variables
$servidor = "127.0.0.1";
$usuario = "root";
$contraseña = ""; 
$basedatos = "usuariosauth";
$puerto = 3307;

// Conexion (Estilo orientado a objetos)
$conexion = new mysqli($servidor, $usuario, $contraseña, $basedatos, $puerto);

// Verificar
if ($conexion->connect_error) {
    die("Conexion fallida: " . $conexion->connect_error);
}
?>