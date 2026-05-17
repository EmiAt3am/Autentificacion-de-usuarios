<?php
session_start();
require 'config/conexion.php';

if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit();
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_actual = $_POST['PasswordActual'];
    $password_nueva = $_POST['PasswordNueva'];
    $password_confirmar = $_POST['PasswordConfirmar'];
    $correo = $_SESSION['correo'];

    
    if ($password_nueva !== $password_confirmar) {
        $mensaje = "<p style='text-align:center; color:red;'>Las contraseñas nuevas no coinciden.</p>";
    } else { 
        $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            
            if (password_verify($password_actual, $usuario['password'])) {
                
                $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
                
                $stmt_update = $conexion->prepare("UPDATE usuarios SET password = ? WHERE correo = ?");
                $stmt_update->bind_param("ss", $nuevo_hash, $correo);
                
                if ($stmt_update->execute()) {
                    $mensaje = "<p style='text-align:center; color:green;'>¡Contraseña actualizada con éxito!</p>";
                } else {
                    $mensaje = "<p style='text-align:center; color:red;'>Error al actualizar la contraseña.</p>";
                }
                $stmt_update->close();
            } else {
                $mensaje = "<p style='text-align:center; color:red;'>La contraseña actual es incorrecta.</p>";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Cambiar Contraseña</h2>
        <p class="descripcion">Ingresa tu contraseña actual y define una nueva de forma segura.</p>

        <?php echo $mensaje; ?>

        <form action="cambiar_password.php" method="POST">
            <div class="grupo">
                <label for="PasswordActual">Contraseña Actual</label>
                <input type="password" id="PasswordActual" name="PasswordActual" required>
            </div>

            <div class="grupo">
                <label for="PasswordNueva">Nueva Contraseña</label>
                <input type="password" id="PasswordNueva" name="PasswordNueva" required>
            </div>

            <div class="grupo">
                <label for="PasswordConfirmar">Confirmar Nueva Contraseña</label>
                <input type="password" id="PasswordConfirmar" name="PasswordConfirmar" required>
            </div>

            <button type="submit">Actualizar Contraseña</button>
        </form>

        <br>
        <p style="text-align: center;">
            <a href="perfil.php" style="color: #666; text-decoration: none;">Volver a mi Perfil</a>
        </p>
    </div>
</body>
</html>