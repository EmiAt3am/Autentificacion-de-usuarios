<?php
require 'config/conexion.php';

// Validacion de entradas
$nombre = htmlspecialchars(trim($_POST['Nombre']));
$apellidos = htmlspecialchars(trim($_POST['Apellidos']));
$cedula = htmlspecialchars(trim($_POST['Cedula']));
$correo = filter_var($_POST['Correo'], FILTER_SANITIZE_EMAIL);
$password = $_POST['Password'];

// Hasheo de la contraseña 
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Verificar si correo ya existe
$verificar = $conexion->prepare("SELECT cedula FROM usuarios WHERE correo = ?");
$verificar->bind_param("s", $correo);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows > 0) {
    echo "<p style='text-align:center; color:red;'>El correo ya está registrado.</p>";
    
    echo "<p style='text-align:center;'><a href='Registro.html'>Volver</a></p>";
} else {
    
    $stmt = $conexion->prepare("INSERT INTO usuarios (cedula, nombre, apellidos, correo, password, fecha_registro) VALUES (?, ?, ?, ?, ?, NOW())");
    
    
    $stmt->bind_param("sssss", $cedula, $nombre, $apellidos, $correo, $password_hashed);
    
    if ($stmt->execute()) {
        echo "<p style='text-align:center; color:green;'>¡Registro exitoso!</p>";
        
    } else {
        echo "<p style='text-align:center; color:red;'>Error al registrar: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

$verificar->close();
$conexion->close();
?>