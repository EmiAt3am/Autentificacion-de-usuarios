<?php
session_start();
require 'config/conexion.php';

// sesion
if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit();
}

// Recibir y sanitizar datos
$nuevo_nombre = htmlspecialchars(trim($_POST['NuevoNombre']));
$nuevo_correo = filter_var(trim($_POST['NuevoCorreo']), FILTER_SANITIZE_EMAIL);
$correo_actual = $_SESSION['correo'];

if (empty($nuevo_nombre) || empty($nuevo_correo)) {
    echo "<p style='text-align:center; color:red; margin-top:50px; font-family:Courier New;'>Error: Ningún campo puede estar vacío.</p>";
    echo "<p style='text-align:center; font-family:Courier New;'><a href='perfil.php'>Volver al Perfil</a></p>";
    exit(); 
}

if (!filter_var($nuevo_correo, FILTER_VALIDATE_EMAIL)) {
    echo "<p style='text-align:center; color:red; margin-top:50px; font-family:Courier New;'>Error: El formato del correo electrónico no es válido.</p>";
    echo "<p style='text-align:center; font-family:Courier New;'><a href='perfil.php'>Volver al Perfil</a></p>";
    exit(); 
}

$stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE correo = ?");
$stmt->bind_param("sss", $nuevo_nombre, $nuevo_correo, $correo_actual);

if ($stmt->execute()) {
    $_SESSION['nombre'] = $nuevo_nombre;
    $_SESSION['correo'] = $nuevo_correo;
    
    echo "<p style='text-align:center; color:green; margin-top:50px; font-family:Courier New;'>Tus datos se actualizaron correctamente.</p>";
    echo "<p style='text-align:center; font-family:Courier New;'><a href='perfil.php'>Volver al Perfil</a></p>";
} else {
    echo "<p style='text-align:center; color:red; margin-top:50px; font-family:Courier New;'>Hubo un error al actualizar tus datos.</p>";
    echo "<p style='text-align:center; font-family:Courier New;'><a href='perfil.php'>Volver al Perfil</a></p>";
}

$stmt->close();
$conexion->close();
?>