<?php
session_start();

require 'config/conexion.php';

//datos del formulario
$correo = filter_var($_POST['Correo'], FILTER_SANITIZE_EMAIL);
$password = $_POST['Password'];

// Buscar al usuario por correo
$stmt = $conexion->prepare("SELECT cedula, nombre, password FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    
    $usuario = $resultado->fetch_assoc();
    
    // Verificar
    if (password_verify($password, $usuario['password'])) {
        // Contraseña correcta
        $_SESSION['cedula'] = $usuario['cedula'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $correo;
        
        
        header("Location: perfil.php");
        exit();
    } else {
        echo "<p style='text-align:center; color:red;'>Contraseña incorrecta.</p>";
        echo "<p style='text-align:center;'><a href='login.html'>Volver</a></p>";
    }
} else {
    echo "<p style='text-align:center; color:red;'>El correo no está registrado.</p>";
    echo "<p style='text-align:center;'><a href='login.html'>Volver</a></p>";
}

$stmt->close();
$conexion->close();
?>